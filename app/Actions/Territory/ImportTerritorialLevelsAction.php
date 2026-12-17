<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Illuminate\Database\Connection;
use Modules\Geo\Models\Comune;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Geo\Rules\ComuneIstatCode;
use Modules\Geo\Support\TerritorialCsv;
use Modules\Geo\Support\TerritorialRowsValidator;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

use function Safe\date;
use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Carica i perimetri territoriali (ATO, distretti...) da un CSV, in modo idempotente e tutto-o-niente
 * (REQ-11/12, laraxot/module_quaeris_fila5#142, #145).
 *
 * Due formati, da caricare in quest'ordine (i membri si agganciano a livelli che devono esistere):
 * `levels` (`tipo;codice;nome;valid_from;valid_to`) e `members` (`tipo;codice;comune;valid_from;valid_to`).
 * Rilanciare lo stesso file non cambia niente (`unchanged`). Una riga puo' solo creare una versione nuova o
 * correggere `nome` / `valid_to` di una esistente: niente si cancella, un perimetro che cambia si chiude con
 * `valid_to` e si apre una versione nuova. Se una sola riga e' scartata non si scrive NIENTE, con o senza
 * `$apply`: l'esito elenca ogni scarto con la riga del file.
 *
 * La fonte (`$source`: ente, atto, data) si dichiara per file e finisce in `source` di ogni livello e di ogni
 * appartenenza creati o corretti: e' il quarto criterio di #142, «dichiarare la fonte». Fino al 16/12 la colonna
 * sui livelli esisteva ma nessuna strada la scriveva, e le appartenenze (il perimetro vero: comune -> ATO)
 * non avevano nemmeno la colonna. Rilanciare un file identico con una fonte nuova e' un update della sola
 * fonte, non `unchanged`: senza, la fonte su righe gia' caricate non si poteva piu' dichiarare.
 *
 * Senza `$apply` e' una prova (dry-run): stesso controllo, nessuna scrittura. Con `$apply` la fonte e'
 * obbligatoria **qui**, non solo nel comando: l'Action e' pubblica e queueable, e una guardia solo nel
 * comando si aggirava chiamandola direttamente (secondo giro #142). Questa Action non porta nessun
 * perimetro: la tabella resta vuota finche' qualcuno con una fonte dichiarata non carica un file.
 *
 * Dichiarata vuol dire dichiarata (terzo giro #142): bastava un carattere, e
 * `-`, `n/a` o il solo anno scrivevano un perimetro con una fonte travestita.
 * La forma documentata e' (ente, atto, data): si esige almeno un nome e un
 * anno, anche in prova se la fonte viene passata, cosi' chi prepara il
 * caricamento lo scopre prima di scrivere. Quarto giro: anche il segnaposto
 * con l'anno appeso (`n/a 2020`, `TBD 2026`, `da definire 2026`) e' chiuso,
 * con un nome di almeno tre lettere, niente parole-segnaposto, niente anno
 * futuro e niente caratteri di controllo. La verita' della dichiarazione
 * resta di chi la firma: qui si chiude solo il segnaposto.
 *
 * @phpstan-type Report array{kind: string, applied: bool, created: int, updated: int, unchanged: int, rejected: list<array{line: int, reason: string}>}
 */
final class ImportTerritorialLevelsAction
{
    use QueueableAction;

    /**
     * @return Report
     */
    public function execute(string $kind, string $csvContent, bool $apply = false, ?string $source = null): array
    {
        $source = $source === null || trim($source) === '' ? null : trim($source);
        Assert::nullOrMaxLength($source, 255, 'La fonte del perimetro sta in 255 caratteri: ente, atto, data.');
        // Fail-closed: scrivere un perimetro senza fonte dichiarata non e'
        // possibile da nessuna strada, comando o chiamata diretta (#142).
        Assert::true(! $apply || $source !== null, 'Per scrivere un perimetro serve la fonte (ente, atto, data): senza, solo prova.');
        Assert::true($source === null || self::sourceIsDeclared($source), 'La fonte del perimetro va dichiarata per intero (ente, atto, data con anno): un segnaposto non e\' una fonte.');

        Assert::inArray($kind, ['levels', 'members'], 'Il formato dei perimetri e\' `levels` o `members`.');

        // Decisione D5 (#142/#146): i tipi di livello sono quelli dichiarati
        // dalla policy (default + custom in configurazione). Un tipo nuovo
        // in un file non crea un perimetro a sorpresa: e' uno scarto
        // nominato e, come ogni scarto, blocca l'intera scrittura.
        $policy = app(GetTerritoryPerimeterPolicyByConfigAction::class)->execute();
        Assert::same([], $policy['blockers'], 'Policy perimetri invalida: '.implode(', ', $policy['blockers']));

        if ($kind === 'levels') {
            $parsed = TerritorialCsv::parse($csvContent, TerritorialRowsValidator::LEVEL_COLUMNS);
            [$parsed, $undeclared] = $this->rejectUndeclaredTypes($parsed, $policy['allowed_types']);
            $levels = $this->existingLevels();
            // I membri esistenti servono al controllo simmetrico: accorciare
            // un livello sotto le sue appartenenze le orfanava in silenzio
            // (quarto giro #142). Un membro gia orfano blocca con uno
            // scarto nominato (quinto giro): riga 0, non e una riga del file.
            $existing = $this->existingMembers($levels);
            $result = TerritorialRowsValidator::levels($parsed['rows'], $levels, $source, $existing['members']);

            return $this->report(
                $kind,
                $apply,
                [...$parsed['rejected'], ...$undeclared, ...$result['rejected'], ...$existing['orphans']],
                array_map(static fn (array $row): string => $row['action'], $result['rows']),
                function () use ($result, $source): void {
                    foreach ($result['rows'] as $row) {
                        $this->writeLevel($row['action'], $row['level'], $source);
                    }
                },
            );
        }

        $parsed = TerritorialCsv::parse($csvContent, TerritorialRowsValidator::MEMBER_COLUMNS);
        [$parsed, $undeclared] = $this->rejectUndeclaredTypes($parsed, $policy['allowed_types']);
        $levels = $this->existingLevels();
        $existing = $this->existingMembers($levels);
        $result = TerritorialRowsValidator::members($parsed['rows'], $levels, $existing['members'], $this->catalogCodes(), $source);

        return $this->report(
            $kind,
            $apply,
            [...$parsed['rejected'], ...$undeclared, ...$result['rejected'], ...$existing['orphans']],
            array_map(static fn (array $row): string => $row['action'], $result['rows']),
            function () use ($result, $source): void {
                foreach ($result['rows'] as $row) {
                    $this->writeMember($row['action'], $row['level_id'], $row['comune_code'], $row['valid_from'], $row['valid_to'], $source);
                }
            },
        );
    }

    /**
     * Separa le righe con tipo non dichiarato dalla policy D5.
     *
     * @param  array{rows: list<array{line: int, values: array<string, string>}>, rejected: list<array{line: int, reason: string}>}  $parsed
     * @param  list<string>  $allowedTypes
     * @return array{array{rows: list<array{line: int, values: array<string, string>}>, rejected: list<array{line: int, reason: string}>}, list<array{line: int, reason: string}>}
     */
    private function rejectUndeclaredTypes(array $parsed, array $allowedTypes): array
    {
        $rows = [];
        $rejected = [];
        foreach ($parsed['rows'] as $row) {
            $type = GetTerritoryPerimeterPolicyByConfigAction::canonicalType($row['values']['tipo'] ?? '');
            // Tipo malformato/riservato resta al validatore (motivo suo);
            // qui si scarta solo il tipo ben formato ma non dichiarato.
            if (preg_match('/\A[a-z][a-z0-9_]{1,31}\z/', $type) === 1
                && ! in_array($type, TerritorialRowsValidator::RESERVED_TYPES, true)
                && ! in_array($type, $allowedTypes, true)) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'type_not_declared'];

                continue;
            }
            $rows[] = $row;
        }
        $parsed['rows'] = $rows;

        return [$parsed, $rejected];
    }

    /**
     * La fonte dichiara qualcosa? Almeno un nome e un anno (ente/atto e
     * data): `-`, `n/a`, `...`, il solo anno o il solo ente non dichiarano
     * da dove viene il perimetro (terzo giro #142). Pura, la usa anche il
     * comando per rifiutare con un errore leggibile invece di un'eccezione.
     */
    public static function sourceIsDeclared(string $source): bool
    {
        $source = trim($source);

        if (preg_match('/\p{Cc}/u', $source) === 1) {
            return false;
        }
        // Forma canonica per i controlli (sesto giro #142): NFKC
        // (fullwidth = stessa parola), caratteri di formato rimossi
        // (zero-width dentro "tbd"/"sconosciuto" non nasconde il
        // segnaposto) e separatori uniformati a spazio (NBSP e trattini
        // in "da-definire" sono la stessa dichiarazione mancante).
        $canonical = $source;
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($canonical, \Normalizer::FORM_KC);
            if (\is_string($normalized)) {
                $canonical = $normalized;
            }
        }
        $canonical = preg_replace('/\p{Cf}/u', '', $canonical) ?? $canonical;
        // Ottavo giro #142: omoglifi cirillici/greci e diacritici
        // combinanti sono la stessa parola per chi legge: `sc\u{043E}n\u{043E}sciut\u{043E}`
        // o `da\u{0300} definire` passavano come fonte dichiarata con
        // l'anno appeso. Solo per il controllo segnaposto: la fonte
        // vera salvata resta quella scritta.
        $canonical = strtr($canonical, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0445}" => 'x', "\u{0443}" => 'y', "\u{0456}" => 'i',
            "\u{0455}" => 's', "\u{0458}" => 'j', "\u{04BB}" => 'h',
            "\u{0410}" => 'A', "\u{0412}" => 'B', "\u{0415}" => 'E', "\u{041A}" => 'K',
            "\u{041C}" => 'M', "\u{041D}" => 'H', "\u{041E}" => 'O', "\u{0420}" => 'P',
            "\u{0421}" => 'C', "\u{0422}" => 'T', "\u{0425}" => 'X', "\u{0405}" => 'S',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03BF}" => 'o', "\u{03C1}" => 'p',
            "\u{03C4}" => 't', "\u{03C7}" => 'x', "\u{03BA}" => 'k', "\u{03BD}" => 'v',
        ]);
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($canonical, \Normalizer::FORM_D);
            if (is_string($decomposed)) {
                $canonical = preg_replace('/\p{Mn}+/u', '', $decomposed) ?? $canonical;
            }
        }
        // Anno in cifre decimali Unicode (dodicesimo giro #142):
        // stessa data dichiarata, non fonte senza anno.
        $canonical = ComuneIstatCode::asciiDigits($canonical);
        $canonical = preg_replace('/[\s\p{Z}_\-\/\.]+/u', ' ', mb_strtolower($canonical)) ?? $canonical;
        $canonical = trim($canonical);

        if (preg_match('/\b(?:19|20)\d{2}\b/', $canonical, $year) !== 1
            || (int) ($year[0] ?? '0') > (int) date('Y') + 1) {
            return false;
        }
        // Un nome, non una lettera: `x 2020` e `n/a 2020` non dichiarano
        // nessun ente.
        if (preg_match('/\p{L}{3,}/u', $canonical) !== 1) {
            return false;
        }
        // Parole-segnaposto anche con l'anno appeso: la dichiarazione
        // resta da fare, e farla dopo aver scritto non e' dichiararla.
        foreach (['tbd', 'xxx', 'n a', 'da definire', 'da dichiarare', 'da confermare', 'da inserire', 'in attesa', 'non noto', 'to be confirmed', 'sconosciut', 'ignot', 'nessun', 'placeholder', 'segnaposto'] as $placeholder) {
            if (str_contains($canonical, $placeholder)) {
                return false;
            }
        }
        // Undicesimo giro #142: separatori dentro la parola
        // (`t.b.d.`, `d a definire`) e sinonimi (`unknown`,
        // `da completare`, `non disponibile`) passavano come fonte
        // dichiarata con l'anno appeso. Controllo sulla forma
        // compatta, senza `na` che colpirebbe parole vere.
        $compact = str_replace(' ', '', $canonical);
        foreach (['tbd', 'dadefinire', 'dadichiarare', 'dacompletare', 'daconfermare', 'dainserire', 'inattesa', 'nonnoto', 'sconosciut', 'segnaposto', 'placeholder', 'unknown', 'tobedefined', 'tobeconfirmed', 'nondisponibile', 'notavailable'] as $placeholder) {
            if (str_contains($compact, $placeholder)) {
                return false;
            }
        }
        // Sinonimi a parola intera (dodicesimo giro #142): bozza/draft/
        // pending/tbc con l'anno appeso passavano come fonte dichiarata.
        // A parola intera, o `pending` colpirebbe `spending`.
        if (preg_match('/\b(?:bozza|draft|pending|tbc)\b/', $canonical) === 1) {
            return false;
        }

        return true;
    }

    /**
     * Conta le righe, e scrive solo se non c'e' nessuno scarto e `$apply` e' vero: tutto in una transazione.
     *
     * @param  list<array{line: int, reason: string}>  $rejected
     * @param  list<string>  $actions  `create`, `update` o `unchanged`, una per riga valida
     * @param  \Closure(): void  $write
     * @return Report
     */
    private function report(string $kind, bool $apply, array $rejected, array $actions, \Closure $write): array
    {
        $counts = ['create' => 0, 'update' => 0, 'unchanged' => 0];
        foreach ($actions as $action) {
            $counts[$action]++;
        }

        $applied = false;
        if ($apply && $rejected === [] && ($counts['create'] + $counts['update']) > 0) {
            $this->connection()->transaction($write);
            $applied = true;
        }

        return [
            'kind' => $kind,
            'applied' => $applied,
            'created' => $counts['create'],
            'updated' => $counts['update'],
            'unchanged' => $counts['unchanged'],
            'rejected' => $rejected,
        ];
    }

    /**
     * @param  'create'|'update'|'unchanged'  $action
     * @param  array{type: string, code: string, name: string, valid_from: string, valid_to: string|null}  $level
     */
    private function writeLevel(string $action, array $level, ?string $source): void
    {
        if ($action === 'create') {
            TerritorialLevel::query()->create([...$level, 'source' => $source]);
        }

        if ($action === 'update') {
            // Identita' senza maiuscole anche in scrittura: una riga in
            // tabella con tipo `ATO` si aggiorna per id, non si manca in
            // silenzio dove il confronto stringhe e' esatto (SQLite).
            // Quinto giro #145: tipo e valid_from si confrontano
            // normalizzati come nel validatore. Una riga manuale con
            // ` ATO ` / ` 2020-01-01 ` veniva accettata in riscrittura
            // e poi non trovata qui (tipo senza trim, data esatta):
            // assert e rollback di tutto il file.
            $existing = TerritorialLevel::query()
                ->where('code', $level['code'])
                ->get()
                ->first(static fn (TerritorialLevel $row): bool => strtolower(trim($row->type)) === $level['type']
                    && trim($row->valid_from) === $level['valid_from']);
            Assert::notNull($existing, 'La versione da correggere deve esistere: il validatore l\'ha vista.');
            // Senza fonte nuova la correzione non cancella quella gia' scritta.
            $existing->update(['name' => $level['name'], 'valid_to' => $level['valid_to'], ...($source === null ? [] : ['source' => $source])]);
        }
    }

    /**
     * @param  'create'|'update'|'unchanged'  $action
     */
    private function writeMember(string $action, int $levelId, string $comuneCode, string $validFrom, ?string $validTo, ?string $source): void
    {
        if ($action === 'create') {
            TerritorialLevelMember::query()->create([
                'territorial_level_id' => $levelId,
                'comune_code' => $comuneCode,
                'source' => $source,
                'valid_from' => $validFrom,
                'valid_to' => $validTo,
            ]);
        }

        if ($action === 'update') {
            // Quinto giro #145: valid_from normalizzata come nel
            // validatore, o una riga manuale con spazi si accetta in
            // riscrittura e non si trova in scrittura.
            $existing = TerritorialLevelMember::query()
                ->where('territorial_level_id', $levelId)
                ->where('comune_code', $comuneCode)
                ->get()
                ->first(static fn (TerritorialLevelMember $row): bool => trim($row->valid_from) === $validFrom);
            // Quarto giro #145: un update che non tocca righe non e' un
            // update riuscito da riportare, e' la riga che il validatore
            // ha visto e la scrittura non trova (forma diversa in tabella).
            Assert::notNull($existing, 'La appartenenza da correggere deve esistere: il validatore l\'ha vista.');
            // Senza fonte nuova la correzione non cancella quella gia' scritta.
            $existing->update(['valid_to' => $validTo, ...($source === null ? [] : ['source' => $source])]);
        }
    }

    /**
     * @return array<string, true>
     */
    private function catalogCodes(): array
    {
        $codes = [];
        foreach (Comune::query()->pluck('codice') as $code) {
            if (is_string($code)) {
                $codes[$code] = true;
            }
        }

        return $codes;
    }

    /**
     * @return list<array{id: int, type: string, code: string, name: string, source: string|null, valid_from: string, valid_to: string|null}>
     */
    private function existingLevels(): array
    {
        $levels = [];
        foreach (TerritorialLevel::query()->get() as $level) {
            $levels[] = [
                // Su MySQL l'id arriva stringa: il validator lo vuole int e memberKey() lo esige.
                'id' => (int) $level->id,
                'type' => $level->type,
                'code' => $level->code,
                'name' => $level->name,
                'source' => $level->source,
                'valid_from' => $level->valid_from,
                'valid_to' => $level->valid_to,
            ];
        }

        return $levels;
    }

    /**
     * @param  list<array{id: int, type: string, code: string, name: string, source: string|null, valid_from: string, valid_to: string|null}>  $levels
     * @return array{members: list<array{level_id: int, type: string, code: string, comune_code: string, source: string|null, valid_from: string, valid_to: string|null}>, orphans: list<array{line: int, reason: string}>}
     */
    private function existingMembers(array $levels): array
    {
        $byId = [];
        foreach ($levels as $level) {
            $byId[$level['id']] = $level;
        }

        $members = [];
        $orphans = [];
        foreach (TerritorialLevelMember::query()->get() as $member) {
            $level = $byId[$member->territorial_level_id] ?? null;
            if ($level === null) {
                // Un'appartenenza senza il suo livello (quinto giro #142):
                // la FK la impedisce da ora, ma una riga legacy orfana puo
                // gia stare in tabella, e saltarla in silenzio faceva
                // scrivere sopra una tabella incoerente mentre il comune
                // risultava non assegnato senza motivo. E uno scarto
                // nominato che blocca il file finche la riga non si
                // corregge: riga 0, non e una riga del file.
                $orphans[] = ['line' => 0, 'reason' => 'existing_orphan_member'];

                continue;
            }

            $members[] = [
                'level_id' => (int) $member->territorial_level_id,
                'type' => $level['type'],
                'code' => $level['code'],
                'comune_code' => $member->comune_code,
                'source' => $member->source,
                'valid_from' => $member->valid_from,
                'valid_to' => $member->valid_to,
            ];
        }

        return ['members' => $members, 'orphans' => $orphans];
    }

    private function connection(): Connection
    {
        $connection = (new TerritorialLevel)->getConnection();
        Assert::isInstanceOf($connection, Connection::class);

        return $connection;
    }
}
