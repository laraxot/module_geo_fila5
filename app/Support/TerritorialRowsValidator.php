<?php

declare(strict_types=1);

namespace Modules\Geo\Support;

use Modules\Geo\Rules\ComuneIstatCode;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Controlla le righe di un CSV di perimetri prima di scrivere (laraxot/module_quaeris_fila5#142, #145). Funzioni
 * pure: le righe esistenti arrivano come argomento, niente database.
 *
 * Il file si applica TUTTO o NIENTE (lo decide `ImportTerritorialLevelsAction`): un perimetro caricato a meta'
 * e' un perimetro sbagliato che nessuno vede. Ogni motivo di scarto e' un codice stabile, con la riga del file.
 *
 * Formato `levels`: `tipo;codice;nome;valid_from;valid_to`. Formato `members`: `tipo;codice;comune;valid_from;valid_to`.
 * Le date sono `Y-m-d`, `valid_to` e' l'ultimo giorno di validita' e puo' mancare. I tipi `comune`, `provincia` e
 * `regione` sono riservati: vengono dal catalogo ISTAT e una riga qui li oscurerebbe.
 *
 * Invariante dei membri: dentro lo stesso tipo di livello un comune sta in un solo livello alla volta (i livelli
 * di un tipo sono una partizione). Con due appartenenze in sovrapposizione la somma dei livelli supererebbe il
 * totale e un comune verrebbe contato due volte.
 *
 * L'identita' di un livello e' (tipo, codice) senza maiuscole (terzo giro
 * #142): il tipo si normalizzava gia' minuscolo, il codice no, e `ato;A1` piu'
 * `ato;a1` creavano due livelli gemelli a cui i membri si agganciavano a
 * seconda della maiuscola digitata. Le chiavi di confronto abbassano anche il
 * codice; la forma scritta resta quella della prima riga (o della riga gia'
 * in tabella, che una riscrittura in maiuscole diverse aggiorna invece di
 * duplicare).
 *
 * @phpstan-type LevelRecord array{type: string, code: string, name: string, valid_from: string, valid_to: string|null}
 * @phpstan-type LevelRow array{id: int, type: string, code: string, name: string, source?: string|null, valid_from: string, valid_to: string|null}
 * @phpstan-type MemberRow array{level_id: int, type: string, code: string, comune_code: string, source?: string|null, valid_from: string, valid_to: string|null}
 * @phpstan-type Rejected array{line: int, reason: string}
 */
final class TerritorialRowsValidator
{
    /** I tipi che esistono gia' come livelli del catalogo. */
    public const array RESERVED_TYPES = ['comune', 'provincia', 'regione'];

    public const array LEVEL_COLUMNS = ['tipo', 'codice', 'nome', 'valid_from', 'valid_to'];

    public const array MEMBER_COLUMNS = ['tipo', 'codice', 'comune', 'valid_from', 'valid_to'];

    /**
     * @param  list<array{line: int, values: array<string, string>}>  $rows
     * @param  list<LevelRow>  $existing  le versioni di livello gia' in tabella
     * @param  list<MemberRow>  $existingMembers  le appartenenze gia' in tabella: accorciare una
     *                                            versione sotto i suoi membri li orfanerebbe in
     *                                            silenzio (il resolver li esclude, il comune
     *                                            risulta non assegnato senza uno scarto), quindi
     *                                            e' uno scarto nominato (quarto giro #142). Ordine
     *                                            dichiarato: prima si chiudono i membri, poi il
     *                                            livello. Un membro gia' fuori dalla validita'
     *                                            esistente non blocca una riscrittura che non
     *                                            accorcia: quel difetto si corregge sui membri.
     * @return array{rows: list<array{line: int, action: 'create'|'update'|'unchanged', level: LevelRecord}>, rejected: list<Rejected>}
     */
    public static function levels(array $rows, array $existing, ?string $source = null, array $existingMembers = []): array
    {
        /** @var array<string, array<string, ValidityPeriod>> $periods type|code => chiave versione => periodo */
        $periods = [];
        /** @var array<string, LevelRow> $existingByKey */
        $existingByKey = [];
        $existingDuplicates = [];
        foreach ($existing as $level) {
            // Il tipo e' documentato minuscolo ma una riga scritta a mano puo'
            // averlo maiuscolo o con spazi (quarto giro #145): le chiavi di
            // confronto normalizzano tipo e codice, o la stessa partizione
            // si sdoppia e la sovrapposizione non si vede.
            $type = strtolower(trim($level['type']));
            $key = self::levelKey($type, $level['code'], ComuneIstatCode::canonicalDigits($level['valid_from']));
            if (isset($existingByKey[$key])) {
                // Identita' gia' duplicata in tabella: entrambe le versioni
                // restano nella mappa dei periodi (la sovrapposizione si
                // vede contro tutte e due) e riscriverla e' uno scarto
                // nominato, non vince l'ultima riga letta.
                $existingDuplicates[$key] = true;
                $periods[self::levelGroupKey($type, $level['code'])][$key.'#'.$level['id']] = new ValidityPeriod(ComuneIstatCode::canonicalDigits($level['valid_from']), self::validTo($level['valid_to']));

                continue;
            }
            $existingByKey[$key] = $level;
            $periods[self::levelGroupKey($type, $level['code'])][$key] = new ValidityPeriod(ComuneIstatCode::canonicalDigits($level['valid_from']), self::validTo($level['valid_to']));
        }

        // Pre-passata (#145): una riga del file che RISCRIVE una versione gia'
        // in tabella (stessa chiave) ne sostituisce subito il periodo nella
        // mappa. Il controllo lavora sullo stato che la tabella avra' DOPO
        // l'import: aprire la versione nuova prima di chiudere la vecchia
        // nel foglio non deve rifiutare un perimetro corretto, e una
        // chiusura che si sovrappone davvero resta rifiutata in ogni ordine.
        // Solo la prima occorrenza valida di ogni chiave: un duplicato nel
        // file non riscrive niente.
        $preSeen = [];
        foreach ($rows as $row) {
            $record = self::levelRecord($row['values']);
            if (is_string($record)) {
                continue;
            }
            $key = self::levelKey($record['type'], $record['code'], $record['valid_from']);
            if (isset($preSeen[$key])) {
                continue;
            }
            $preSeen[$key] = true;
            if (isset($existingByKey[$key])) {
                $periods[self::levelGroupKey($record['type'], $record['code'])][$key] = new ValidityPeriod($record['valid_from'], $record['valid_to']);
            }
        }

        $accepted = [];
        $rejected = [];
        $seen = [];
        foreach ($rows as $row) {
            $record = self::levelRecord($row['values']);
            if (is_string($record)) {
                $rejected[] = ['line' => $row['line'], 'reason' => $record];

                continue;
            }

            $key = self::levelKey($record['type'], $record['code'], $record['valid_from']);
            if (isset($seen[$key])) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'duplicate_in_file'];

                continue;
            }
            $seen[$key] = true;

            if (isset($existingDuplicates[$key])) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'existing_duplicate'];

                continue;
            }

            $period = new ValidityPeriod($record['valid_from'], $record['valid_to']);
            if (self::overlapsOther($periods[self::levelGroupKey($record['type'], $record['code'])] ?? [], $key, $period)) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'overlaps_other_version'];

                continue;
            }
            $current = $existingByKey[$key] ?? null;
            if ($current !== null && self::orphansMembers($current, $period, $existingMembers)) {
                // La pre-passata aveva gia' sostituito il periodo: si
                // ripristina quello esistente, la riga scartata non deve
                // cambiare i controlli delle righe seguenti.
                $periods[self::levelGroupKey($record['type'], $record['code'])][$key] =
                    new ValidityPeriod(ComuneIstatCode::canonicalDigits($current['valid_from']), self::validTo($current['valid_to']));
                $rejected[] = ['line' => $row['line'], 'reason' => 'members_outside_level_validity'];

                continue;
            }
            $periods[self::levelGroupKey($record['type'], $record['code'])][$key] = $period;

            if ($current !== null) {
                // Riscrittura in maiuscole diverse: la forma del codice resta
                // quella in tabella, cosi' l'update la trova anche dove il
                // confronto stringhe e' esatto (SQLite).
                $record['code'] = $current['code'];
            }
            // Una fonte nuova su una riga altrimenti identica e' un update, non `unchanged`:
            // altrimenti dichiarare la fonte su righe gia' caricate non la scriverebbe mai (#142).
            $action = match (true) {
                $current === null => 'create',
                trim($current['name']) === $record['name'] && self::validTo($current['valid_to']) === $record['valid_to']
                    && ($source === null || ($current['source'] ?? null) === $source) => 'unchanged',
                default => 'update',
            };
            $accepted[] = ['line' => $row['line'], 'action' => $action, 'level' => $record];
        }

        return ['rows' => $accepted, 'rejected' => $rejected];
    }

    /**
     * @param  list<array{line: int, values: array<string, string>}>  $rows
     * @param  list<LevelRow>  $levels  le versioni di livello in tabella: i membri si agganciano a queste
     * @param  list<MemberRow>  $existing  le appartenenze gia' in tabella
     * @param  array<string, mixed>  $catalogCodes  i codici ISTAT del catalogo, come chiavi
     * @return array{rows: list<array{line: int, action: 'create'|'update'|'unchanged', level_id: int, comune_code: string, valid_from: string, valid_to: string|null}>, rejected: list<Rejected>}
     */
    public static function members(array $rows, array $levels, array $existing, array $catalogCodes, ?string $source = null): array
    {
        /** @var array<string, list<array{id: int, period: ValidityPeriod}>> $versions type|code => versioni */
        $versions = [];
        foreach ($levels as $level) {
            $versions[self::levelGroupKey($level['type'], $level['code'])][] = ['id' => $level['id'], 'period' => new ValidityPeriod(ComuneIstatCode::canonicalDigits($level['valid_from']), self::validTo($level['valid_to']))];
        }

        /** @var array<string, array<string, ValidityPeriod>> $partition type|comune => chiave appartenenza => periodo */
        $partition = [];
        /** @var array<string, MemberRow> $existingByKey */
        $existingByKey = [];
        $existingDuplicates = [];
        foreach ($existing as $member) {
            // Comune canonico anche per l'esistente (quarto giro #145):
            // una riga manuale `1001` e' lo stesso comune di `001001` nel
            // file, altrimenti la partizione si sdoppia e l'import scrive
            // una sovrapposizione che il resolver rifiuta solo dopo.
            $comune = self::canonicalComune($member['comune_code']);
            $key = self::memberKey($member['level_id'], $comune, ComuneIstatCode::canonicalDigits($member['valid_from']));
            $partitionKey = self::canonicalLevelType($member['type']).'|'.$comune;
            if (isset($existingByKey[$key])) {
                $existingDuplicates[$key] = true;
                $partition[$partitionKey][$key.'#dup'] = new ValidityPeriod(ComuneIstatCode::canonicalDigits($member['valid_from']), self::validTo($member['valid_to']));

                continue;
            }
            $existingByKey[$key] = $member;
            $partition[$partitionKey][$key] = new ValidityPeriod(ComuneIstatCode::canonicalDigits($member['valid_from']), self::validTo($member['valid_to']));
        }

        // Pre-passata come in levels(): chiudere un'appartenenza e aprirne
        // un'altra dello stesso comune deve valere in entrambi gli ordini
        // del foglio (#145). Solo la prima occorrenza valida di ogni chiave.
        $preSeen = [];
        foreach ($rows as $row) {
            $result = self::memberRecord($row['values'], $versions, $catalogCodes);
            if (is_string($result)) {
                continue;
            }
            $key = self::memberKey($result['level_id'], $result['comune_code'], $result['valid_from']);
            if (isset($preSeen[$key])) {
                continue;
            }
            $preSeen[$key] = true;
            if (isset($existingByKey[$key])) {
                $partition[$result['type'].'|'.$result['comune_code']][$key] = new ValidityPeriod($result['valid_from'], $result['valid_to']);
            }
        }

        $accepted = [];
        $rejected = [];
        $seen = [];
        foreach ($rows as $row) {
            $result = self::memberRecord($row['values'], $versions, $catalogCodes);
            if (is_string($result)) {
                $rejected[] = ['line' => $row['line'], 'reason' => $result];

                continue;
            }

            $key = self::memberKey($result['level_id'], $result['comune_code'], $result['valid_from']);
            if (isset($seen[$key])) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'duplicate_in_file'];

                continue;
            }
            $seen[$key] = true;

            if (isset($existingDuplicates[$key])) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'existing_duplicate'];

                continue;
            }

            $period = new ValidityPeriod($result['valid_from'], $result['valid_to']);
            $partitionKey = $result['type'].'|'.$result['comune_code'];
            if (self::overlapsOther($partition[$partitionKey] ?? [], $key, $period)) {
                $rejected[] = ['line' => $row['line'], 'reason' => 'comune_already_in_level_of_type'];

                continue;
            }
            $partition[$partitionKey][$key] = $period;

            $current = $existingByKey[$key] ?? null;
            $accepted[] = [
                'line' => $row['line'],
                'action' => match (true) {
                    $current === null => 'create',
                    self::validTo($current['valid_to']) === $result['valid_to']
                        && ($source === null || ($current['source'] ?? null) === $source) => 'unchanged',
                    default => 'update',
                },
                'level_id' => $result['level_id'],
                // Forma in tabella se riscrive (come il codice livello):
                // l'update deve trovare la riga anche se scritta `1001`.
                'comune_code' => $current['comune_code'] ?? $result['comune_code'],
                'valid_from' => $result['valid_from'],
                'valid_to' => $result['valid_to'],
            ];
        }

        return ['rows' => $accepted, 'rejected' => $rejected];
    }

    /**
     * @param  array<string, string>  $values
     * @return LevelRecord|string il record, o il codice del motivo di scarto
     */
    private static function levelRecord(array $values): array|string
    {
        $type = mb_strtolower(self::canonicalText($values['tipo'] ?? ''));
        if (preg_match('/\A[a-z][a-z0-9_]{1,31}\z/', $type) !== 1) {
            return 'type_invalid';
        }
        if (in_array($type, self::RESERVED_TYPES, true)) {
            return 'type_reserved';
        }

        $code = self::canonicalText($values['codice'] ?? '');
        if ($code === '' || mb_strlen($code) > 32 || preg_match('/[\p{Cc}\p{Cf}]/u', $code) === 1) {
            return 'code_invalid';
        }

        // Nome: gli spazi (anche a capo da campo CSV quotato) si
        // compattano; controlli e caratteri di formato (bidi,
        // zero-width) restano uno scarto nominato (sesto giro #142).
        $name = self::canonicalText(preg_replace('/[\s\p{Z}]+/u', ' ', $values['nome'] ?? '') ?? '');
        if ($name === '' || mb_strlen($name) > 255 || preg_match('/[\p{Cc}\p{Cf}]/u', $name) === 1) {
            return 'name_invalid';
        }

        $period = self::period($values['valid_from'] ?? '', $values['valid_to'] ?? '');
        if (is_string($period)) {
            return $period;
        }

        return ['type' => $type, 'code' => $code, 'name' => $name, 'valid_from' => $period->validFrom, 'valid_to' => $period->validTo];
    }

    /**
     * @param  array<string, string>  $values
     * @param  array<string, list<array{id: int, period: ValidityPeriod}>>  $versions
     * @param  array<string, mixed>  $catalogCodes
     * @return array{level_id: int, type: string, comune_code: string, valid_from: string, valid_to: string|null}|string
     */
    private static function memberRecord(array $values, array $versions, array $catalogCodes): array|string
    {
        $type = mb_strtolower(self::canonicalText($values['tipo'] ?? ''));
        // Stessa identita dei livelli (quinto giro #142): un tipo riservato
        // o invalido gia in tabella (riga manuale) non diventa un livello
        // vero dalla porta dei membri.
        if (preg_match('/\A[a-z][a-z0-9_]{1,31}\z/', $type) !== 1) {
            return 'type_invalid';
        }
        if (in_array($type, self::RESERVED_TYPES, true)) {
            return 'type_reserved';
        }
        $code = self::canonicalText($values['codice'] ?? '');
        if ($code === '' || mb_strlen($code) > 32 || preg_match('/[\p{Cc}\p{Cf}]/u', $code) === 1) {
            return 'code_invalid';
        }

        $period = self::period($values['valid_from'] ?? '', $values['valid_to'] ?? '');
        if (is_string($period)) {
            return $period;
        }

        $found = array_values(array_filter(
            $versions[self::levelGroupKey($type, $code)] ?? [],
            static fn (array $version): bool => $version['period']->contains($period->validFrom),
        ));
        if (count($found) !== 1) {
            return 'level_not_found';
        }

        $comune = self::istatCode($values['comune'] ?? '');
        if ($comune === null || ! array_key_exists($comune, $catalogCodes)) {
            return 'comune_unknown';
        }

        if (! $found[0]['period']->covers($period)) {
            return 'outside_level_validity';
        }

        return ['level_id' => $found[0]['id'], 'type' => $type, 'comune_code' => $comune, 'valid_from' => $period->validFrom, 'valid_to' => $period->validTo];
    }

    /**
     * Sei cifre; quattro o cinque si completano con lo zero che un foglio di calcolo toglie (`28060` -> `028060`),
     * come fa l'import dei contatti. Qualunque altra cosa non e' un codice ISTAT.
     */
    private static function istatCode(string $raw): ?string
    {
        $code = ComuneIstatCode::canonicalDigits($raw);
        if (preg_match('/\A\d{4,5}\z/', $code) === 1) {
            $code = str_pad($code, 6, '0', STR_PAD_LEFT);
        }

        return preg_match('/\A\d{6}\z/', $code) === 1 ? $code : null;
    }

    private static function period(string $from, string $to): ValidityPeriod|string
    {
        // Date in forma canonica come il resto della riga
        // (undicesimo giro #142): cifre fullwidth e bordi NBSP sono
        // la stessa data Y-m-d.
        $from = ComuneIstatCode::canonicalDigits($from);
        $to = ComuneIstatCode::canonicalDigits($to);
        if (! ValidityPeriod::isDate($from)) {
            return 'valid_from_invalid';
        }

        if ($to !== '' && (! ValidityPeriod::isDate($to) || $to < $from)) {
            return 'valid_to_invalid';
        }

        return new ValidityPeriod($from, $to === '' ? null : $to);
    }

    /**
     * Il periodo si sovrappone a un'altra versione gia' nota? La propria chiave non conta: riscrivere
     * una versione non e' sovrapporsi a se' stessi.
     *
     * Le versioni che il file stesso sta riscrivendo sono state sostituite nella mappa PRIMA di questo
     * controllo, e il motivo e' un difetto misurato il 2026-12-16: un file che chiudeva l'appartenenza
     * di un comune a un ato e ne apriva un'altra al giorno dopo veniva accettato se la chiusura stava
     * sopra e rifiutato (`comune_already_in_level_of_type`) se stava sotto, perche' la riga nuova
     * veniva confrontata con la validita' VECCHIA — ancora aperta — di una riga che il file stesso
     * chiudeva. Con l'import tutto-o-niente questo significa che lo stesso perimetro passa o non passa
     * a seconda di come e' ordinato il foglio, e l'unico modo di indovinare era riordinare le righe.
     *
     * Resta invece «vince la prima» fra due righe NUOVE dello stesso file che si sovrappongono: quelle
     * non riscrivono niente, sono il file che contraddice se' stesso, e la riga scartata va segnalata.
     *
     * @param  array<string, ValidityPeriod>  $others  chiave => periodo
     */
    private static function overlapsOther(array $others, string $selfKey, ValidityPeriod $period): bool
    {
        foreach ($others as $key => $other) {
            if ($key !== $selfKey && $other->overlaps($period)) {
                return true;
            }
        }

        return false;
    }

    private static function levelKey(string $type, string $code, string $from): string
    {
        return self::levelGroupKey($type, $code).'|'.$from;
    }

    /**
     * Identita' del livello senza maiuscole ne' spazi: tipo e codice
     * confrontati ripuliti e minuscoli. Codice in forma canonica NFC
     * (sesto giro #142): "A + accento combinante" e "À" composta sono
     * lo stesso livello, non due gemelli a cui i membri si agganciano
     * a seconda della codifica del foglio; i caratteri di formato
     * nelle righe esistenti non sdoppiano l'identita'.
     */
    private static function levelGroupKey(string $type, string $code): string
    {
        return self::canonicalLevelType($type).'|'.mb_strtolower(self::canonicalLevelCode($code));
    }

    /**
     * Codice livello in forma canonica (NFKC, senza caratteri di formato,
     * bordi Unicode ripuliti): la stessa identita' che il validatore usa
     * per le chiavi, esposta per resolver e selettore, che prima
     * confrontavano solo trim/minuscolo e sdoppiavano la forma fullwidth
     * (undicesimo giro #81/#145).
     */
    public static function canonicalLevelCode(string $code): string
    {
        return preg_replace('/\p{Cf}/u', '', self::canonicalText($code)) ?? $code;
    }

    /**
     * Tipo livello in forma canonica (NFKC, senza caratteri di formato,
     * minuscolo): l'import accetta `ato` scritto fullwidth e lo conserva
     * canonico, ma resolver e selettore confrontavano solo trim/minuscolo
     * e una riga manuale fullwidth era un altro tipo — partizione
     * aggirata e unita' invisibile (dodicesimo giro #81/#145).
     */
    public static function canonicalLevelType(string $type): string
    {
        return mb_strtolower(self::canonicalLevelCode($type));
    }

    /**
     * Nome livello in forma canonica (NFKC, senza caratteri di
     * formato, spazi Unicode compattati come nel validatore import):
     * tredicesimo giro #81/#145, selettore catalogo e resolver
     * facevano solo trim ASCII, quindi `Padova` con NBSP in coda era
     * un nome diverso (unita' ambigua che spariva) e un nome di soli
     * NBSP passava come nome vero.
     */
    public static function canonicalLevelName(string $name): string
    {
        $name = preg_replace('/[\\s\\p{Z}]+/u', ' ', self::canonicalText($name)) ?? $name;

        return self::canonicalText(preg_replace('/\\p{Cf}/u', '', $name) ?? $name);
    }

    /**
     * Testo in forma canonica NFKC con bordi Unicode ripuliti. Ottavo
     * giro #142: NFC univa composta/decomposta ma il codice fullwidth
     * restava un gemello del codice ASCII (due livelli, membri
     * agganciati a seconda della scrittura del foglio).
     */
    private static function canonicalText(string $value): string
    {
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($value, \Normalizer::FORM_KC);
            if (\is_string($normalized)) {
                $value = $normalized;
            }
        }
        // Cifre decimali Unicode (dodicesimo giro #142): codice
        // livello `A` + cifra arabo-indica e' lo stesso livello di
        // `A1`, non un gemello. I caratteri di formato restano:
        // codice/nome con invisibili interni restano scarto nominato.
        $value = ComuneIstatCode::asciiDigits($value);

        return preg_replace('/\A[\s\p{Z}\x{FEFF}]+|[\s\p{Z}\x{FEFF}]+\z/u', '', $value) ?? trim($value);
    }

    /** Codice comune canonico a sei cifre per il confronto con l'esistente. */
    private static function canonicalComune(string $code): string
    {
        // Anche fullwidth/NBSP (undicesimo giro #142): una riga
        // esistente cosi' scritta e' lo stesso comune, altrimenti la
        // partizione si sdoppia e il comune si conta due volte.
        $code = ComuneIstatCode::canonicalDigits($code);

        // Anche uno zero in piu' (0001001, sesto giro #145): stessa
        // forma canonica a sei cifre, o partizione e resolver lo
        // tengono distinto da 001001.
        if (! ctype_digit($code)) {
            return $code;
        }
        $stripped = ltrim($code, '0');

        return strlen($stripped) <= 6 ? str_pad($stripped, 6, '0', STR_PAD_LEFT) : $code;
    }

    /** `valid_to` vuoto in tabella e' aperto, come nel file. */
    private static function validTo(?string $to): ?string
    {
        return $to === null || ComuneIstatCode::canonicalDigits($to) === '' ? null : ComuneIstatCode::canonicalDigits($to);
    }

    /**
     * La nuova validita' lascia fuori un'appartenenza che quella esistente
     * copriva? Solo l'accorciamento conta: un membro gia' fuori prima non
     * e' un difetto introdotto da questa riga.
     *
     * @param  LevelRow  $current
     * @param  list<MemberRow>  $existingMembers
     */
    private static function orphansMembers(array $current, ValidityPeriod $period, array $existingMembers): bool
    {
        $old = new ValidityPeriod(ComuneIstatCode::canonicalDigits($current['valid_from']), self::validTo($current['valid_to']));
        foreach ($existingMembers as $member) {
            if ($member['level_id'] !== $current['id']) {
                continue;
            }
            $from = ComuneIstatCode::canonicalDigits($member['valid_from']);
            $to = self::validTo($member['valid_to']);
            if (! ValidityPeriod::isDate($from) || ($to !== null && ! ValidityPeriod::isDate($to)) || ($to !== null && $to < $from)) {
                continue;
            }
            $memberPeriod = new ValidityPeriod($from, $to);
            if ($old->covers($memberPeriod) && ! $period->covers($memberPeriod)) {
                return true;
            }
        }

        return false;
    }

    private static function memberKey(int $levelId, string $comune, string $from): string
    {
        return $levelId.'|'.$comune.'|'.$from;
    }
}
