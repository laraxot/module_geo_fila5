<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Geo\Rules\ComuneIstatCode;
use Modules\Geo\Support\TerritorialRowsValidator;
use Modules\Geo\Support\ValidityPeriod;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * Il perimetro dei livelli territoriali ALLA DATA D (REQ-12, laraxot/module_quaeris_fila5#145): quali comuni
 * stanno in quale livello quel giorno. Una riga conta se valgono la versione del livello E l'appartenenza del
 * comune; si leggono anche le righe chiuse, che non si cancellano mai.
 *
 * Un report rifatto con la stessa data di riferimento da' lo stesso perimetro anche dopo che un nuovo perimetro
 * e' stato caricato: le versioni nuove si aggiungono con `valid_from` successivo e chiudono le vecchie con
 * `valid_to`, quindi non spostano nessuna data passata. Non vale per il catalogo ISTAT dei comuni, che e' un
 * file corrente senza storia (vedi `GetComuniCatalogVersionAction`).
 *
 * Il filtro per data e' PHP (`ValidityPeriod`), non SQL: una sola definizione di «valida alla data».
 *
 * Fail-closed sulle sovrapposizioni: l'import rifiuta un comune in due livelli dello stesso tipo
 * (`TerritorialRowsValidator`), ma righe gia' in tabella possono esserlo comunque (correzione
 * retroattiva, scrittura manuale, import aggirato). Alla data un comune in due livelli dello stesso
 * tipo — o due versioni dello stesso livello, o un'appartenenza duplicata — e' un errore esplicito,
 * mai una scelta silenziosa del primo livello restituito dal database ne' un doppio conteggio.
 * Tipi diversi per lo stesso comune (ATO e distretto) restano legittimi.
 *
 * @phpstan-type PerimeterRow array{level_id: int, type: string, code: string, name: string, level_from: string, level_to: string|null, comune_code: string, member_from: string, member_to: string|null}
 */
final class ResolvePerimeterAtDateAction
{
    use QueueableAction;

    /**
     * @return list<PerimeterRow>
     */
    public function execute(string $date, ?string $type = null): array
    {
        return self::filterAtDate($this->allRows($type), $date);
    }

    /**
     * @param  list<PerimeterRow>  $rows
     * @return list<PerimeterRow>
     */
    public static function filterAtDate(array $rows, string $date): array
    {
        // Quarto giro #145: la data si valida anche con zero righe. Prima
        // una data libera su un perimetro vuoto tornava [] in silenzio,
        // indistinguibile da «nessun perimetro a quella data».
        $date = ComuneIstatCode::canonicalDigits($date);
        if (! ValidityPeriod::isDate($date)) {
            throw new \InvalidArgumentException("Data non valida (atteso Y-m-d): {$date}");
        }

        $valid = [];
        foreach ($rows as $row) {
            $row = self::normalizeRow($row, strict: false);
            if (self::periodContains($row['level_from'], $row['level_to'], $date)
                && self::periodContains($row['member_from'], $row['member_to'], $date)) {
                // Solo cio' che vale alla data deve essere coerente: una
                // versione chiusa con nome vuoto non blocca il report di
                // oggi, una valida si'.
                $valid[] = self::normalizeRow($row);
            }
        }

        self::assertUnambiguous($valid);

        return $valid;
    }

    /**
     * La riga vale alla data? Una validita' invertita (`valid_to`
     * prima di `valid_from`, riga manuale fuori dall'import che la
     * rifiuta) non vale a nessuna data: non deve bloccare il report
     * di una data in cui non conta, come una versione chiusa
     * incoerente (quarto giro, allargato al quindicesimo #145).
     * Date malformate restano un errore nominato di `ValidityPeriod`:
     * li' non si puo' sapere a quali date la riga varrebbe.
     */
    private static function periodContains(string $from, ?string $to, string $date): bool
    {
        if ($to !== null && ValidityPeriod::isDate($from) && ValidityPeriod::isDate($to) && $to < $from) {
            return false;
        }

        return (new ValidityPeriod($from, $to))->contains($date);
    }

    /**
     * Forma canonica di una riga, anche scritta a mano fuori dall'import
     * (quarto giro #81/#145): tipo minuscolo senza spazi, codice/nome
     * ripuliti, comune a sei cifre, date ripulite e `valid_to` vuoto =
     * aperto. Senza, il selettore offriva `ATO-1` (ripulito) e il filtro
     * cercava ` ATO-1 ` in tabella: stessa unita', elenco vuoto.
     * Codice o nome vuoto su una riga che vale e' un errore nominato,
     * non una cella senza nome in aggregazione.
     *
     * @param  PerimeterRow  $row
     * @return PerimeterRow
     */
    private static function normalizeRow(array $row, bool $strict = true): array
    {
        $row['type'] = TerritorialRowsValidator::canonicalLevelType($row['type']);
        $row['code'] = TerritorialRowsValidator::canonicalLevelCode($row['code']);
        $row['name'] = TerritorialRowsValidator::canonicalLevelName($row['name']);
        $row['comune_code'] = self::canonicalComune($row['comune_code']);
        // Date nella stessa forma canonica del validatore import
        // (tredicesimo giro #145): cifre fullwidth e bordi NBSP sono
        // la stessa data Y-m-d e un valid_to di soli spazi Unicode e'
        // aperto. Col solo trim ASCII una riga manuale cosi' scritta
        // esplodeva come data non valida e fermava il report storico.
        $row['level_from'] = ComuneIstatCode::canonicalDigits($row['level_from']);
        $row['member_from'] = ComuneIstatCode::canonicalDigits($row['member_from']);
        $levelTo = $row['level_to'] === null ? '' : ComuneIstatCode::canonicalDigits($row['level_to']);
        $memberTo = $row['member_to'] === null ? '' : ComuneIstatCode::canonicalDigits($row['member_to']);
        $row['level_to'] = $levelTo === '' ? null : $levelTo;
        $row['member_to'] = $memberTo === '' ? null : $memberTo;

        if ($strict && ($row['type'] === '' || $row['code'] === '' || $row['name'] === '' || $row['comune_code'] === '')) {
            throw new \InvalidArgumentException(
                "Perimetro non valido: tipo, codice, nome e comune devono essere dichiarati (livello {$row['level_id']})."
            );
        }

        return $row;
    }

    /**
     * Dentro un tipo i livelli sono una partizione: alla stessa data un comune sta in un solo
     * livello di quel tipo, in una sola versione, una sola volta.
     *
     * @param  list<PerimeterRow>  $rows  righe gia' filtrate alla data
     */
    private static function assertUnambiguous(array $rows): void
    {
        /** @var array<string, PerimeterRow> $seen tipo|comune => riga */
        $seen = [];
        /** @var array<string, int> $versions tipo|codice => level_id */
        $versions = [];
        foreach ($rows as $row) {
            $row = self::normalizeRow($row);
            // Due versioni dello stesso livello valide insieme sono un errore
            // anche con comuni disgiunti: l'import le rifiuta, alla data non
            // devono diventare un'unione silenziosa (#145).
            $versionKey = $row['type'].'|'.mb_strtolower($row['code']);
            $versionId = $versions[$versionKey] ?? null;
            if ($versionId !== null && $versionId !== $row['level_id']) {
                throw new \InvalidArgumentException(
                    "Perimetro ambiguo: versioni sovrapposte del livello {$row['type']}|{$row['code']} alla stessa data: correggere le validita', nessuna aggregazione su dati sovrapposti."
                );
            }
            $versions[$versionKey] = $row['level_id'];

            // Tipo minuscolo e codice comune a sei cifre sono la forma
            // canonica: una riga scritta a mano con tipo maiuscolo o senza
            // lo zero iniziale e' lo stesso tipo/comune, non un altro.
            $key = $row['type'].'|'.$row['comune_code'];
            $previous = $seen[$key] ?? null;
            if ($previous !== null) {
                throw new \InvalidArgumentException(
                    $previous['level_id'] === $row['level_id']
                        ? "Perimetro ambiguo: appartenenza duplicata del comune {$row['comune_code']} al livello {$row['type']}|{$row['code']} alla stessa data: correggere le validita', nessuna aggregazione su dati sovrapposti."
                        : "Perimetro ambiguo: il comune {$row['comune_code']} sta in due livelli di tipo {$row['type']} ({$previous['code']} e {$row['code']}) alla stessa data: correggere le validita', nessuna aggregazione su dati sovrapposti."
                );
            }
            $seen[$key] = $row;
        }
    }

    /** Codice comune nella forma canonica a sei cifre, per il confronto. */
    private static function canonicalComune(string $code): string
    {
        // Anche cifre fullwidth/NBSP (dodicesimo giro #145), come nel
        // validatore: senza, il comune fullwidth era un altro comune e
        // la partizione alla data si aggirava con la stessa scrittura
        // che l'import canonizza.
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

    /**
     * I comuni di ciascun livello. Chiave `tipo|codice`, in ordine stabile.
     *
     * @param  list<PerimeterRow>  $rows
     * @return array<string, array{type: string, code: string, name: string, comuni: list<string>}>
     */
    public static function comuniByLevel(array $rows): array
    {
        self::assertUnambiguous($rows);

        $levels = [];
        foreach ($rows as $row) {
            $row = self::normalizeRow($row);
            // Chiave senza maiuscole come l'identita' del validatore:
            // A1/a1/fullwidth dello stesso livello non sdoppiano i comuni
            // (undicesimo giro #145); resta la prima forma canonica.
            $identity = $row['type'].'|'.mb_strtolower($row['code']);
            $key = $levels[$identity]['key'] ?? $row['type'].'|'.$row['code'];
            $levels[$identity] ??= ['key' => $key, 'type' => $row['type'], 'code' => $row['code'], 'name' => $row['name'], 'comuni' => []];
            $levels[$identity]['comuni'][] = $row['comune_code'];
        }

        $byKey = [];
        foreach ($levels as $level) {
            sort($level['comuni']);
            $key = $level['key'];
            unset($level['key']);
            $byKey[$key] = $level;
        }
        ksort($byKey);

        return $byKey;
    }

    /**
     * I livelli di ciascun comune. Chiave `Comune.codice`.
     *
     * @param  list<PerimeterRow>  $rows
     * @return array<string, list<array{type: string, code: string, name: string}>>
     */
    public static function levelsByComune(array $rows): array
    {
        self::assertUnambiguous($rows);

        $comuni = [];
        foreach ($rows as $row) {
            // Chiave canonica a sei cifre: chi cerca nel catalogo (aggregazione,
            // comuni non assegnati) cerca 001001 anche se una riga scritta a
            // mano porta 1001, altrimenti il comune e' assegnato e non
            // assegnato insieme (#142, terzo giro).
            $row = self::normalizeRow($row);
            $comuni[$row['comune_code']][] = ['type' => $row['type'], 'code' => $row['code'], 'name' => $row['name']];
        }

        ksort($comuni);

        return $comuni;
    }

    /**
     * Tutte le righe, validita' comprese: le date si applicano dopo, in PHP.
     *
     * @return list<PerimeterRow>
     */
    private function allRows(?string $type): array
    {
        $members = (new TerritorialLevelMember)->getTable();
        $levels = (new TerritorialLevel)->getTable();

        $found = TerritorialLevelMember::query()
            ->toBase()
            ->join($levels, $levels.'.id', '=', $members.'.territorial_level_id')
            ->select([
                $levels.'.id as level_id',
                $levels.'.type',
                $levels.'.code',
                $levels.'.name',
                $levels.'.valid_from as level_from',
                $levels.'.valid_to as level_to',
                $members.'.comune_code',
                $members.'.valid_from as member_from',
                $members.'.valid_to as member_to',
            ])
            ->get();

        $rows = [];
        foreach ($found as $row) {
            $row = (array) $row;
            $levelId = $row['level_id'] ?? null;
            $typeValue = $row['type'] ?? null;
            $code = $row['code'] ?? null;
            $name = $row['name'] ?? null;
            $levelFrom = $row['level_from'] ?? null;
            $levelTo = $row['level_to'] ?? null;
            $comune = $row['comune_code'] ?? null;
            $memberFrom = $row['member_from'] ?? null;
            $memberTo = $row['member_to'] ?? null;

            // Id stretto (quarto giro #145): `7.9` da una riga manuale non
            // deve diventare il livello 7 per cast.
            Assert::true(
                is_int($levelId) || (is_string($levelId) && $levelId !== '' && ctype_digit($levelId)),
                'territorial_levels.id deve essere un intero.'
            );
            Assert::string($typeValue);
            Assert::string($code);
            Assert::string($name);
            Assert::string($levelFrom);
            Assert::nullOrString($levelTo);
            Assert::string($comune);
            Assert::string($memberFrom);
            Assert::nullOrString($memberTo);

            // Tipo confrontato minuscolo come ovunque: `ATO` e `ato` sono lo
            // stesso tipo anche dove il confronto stringhe e' esatto (SQLite).
            if ($type !== null && TerritorialRowsValidator::canonicalLevelType($type) !== TerritorialRowsValidator::canonicalLevelType($typeValue)) {
                continue;
            }

            $rows[] = [
                'level_id' => (int) $levelId,
                'type' => $typeValue,
                'code' => $code,
                'name' => $name,
                'level_from' => $levelFrom,
                'level_to' => $levelTo,
                'comune_code' => $comune,
                'member_from' => $memberFrom,
                'member_to' => $memberTo,
            ];
        }

        return $rows;
    }
}
