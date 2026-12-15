<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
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
        return array_values(array_filter(
            $rows,
            static fn (array $row): bool => (new ValidityPeriod($row['level_from'], $row['level_to']))->contains($date)
                && (new ValidityPeriod($row['member_from'], $row['member_to']))->contains($date),
        ));
    }

    /**
     * I comuni di ciascun livello. Chiave `tipo|codice`, in ordine stabile.
     *
     * @param  list<PerimeterRow>  $rows
     * @return array<string, array{type: string, code: string, name: string, comuni: list<string>}>
     */
    public static function comuniByLevel(array $rows): array
    {
        $levels = [];
        foreach ($rows as $row) {
            $key = $row['type'].'|'.$row['code'];
            $levels[$key] ??= ['type' => $row['type'], 'code' => $row['code'], 'name' => $row['name'], 'comuni' => []];
            $levels[$key]['comuni'][] = $row['comune_code'];
        }

        ksort($levels);
        foreach ($levels as &$level) {
            sort($level['comuni']);
        }
        unset($level);

        return $levels;
    }

    /**
     * I livelli di ciascun comune. Chiave `Comune.codice`.
     *
     * @param  list<PerimeterRow>  $rows
     * @return array<string, list<array{type: string, code: string, name: string}>>
     */
    public static function levelsByComune(array $rows): array
    {
        $comuni = [];
        foreach ($rows as $row) {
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
            ->when($type !== null, static fn ($query) => $query->where($levels.'.type', $type))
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
            $type = $row['type'] ?? null;
            $code = $row['code'] ?? null;
            $name = $row['name'] ?? null;
            $levelFrom = $row['level_from'] ?? null;
            $levelTo = $row['level_to'] ?? null;
            $comune = $row['comune_code'] ?? null;
            $memberFrom = $row['member_from'] ?? null;
            $memberTo = $row['member_to'] ?? null;

            Assert::numeric($levelId);
            Assert::string($type);
            Assert::string($code);
            Assert::string($name);
            Assert::string($levelFrom);
            Assert::nullOrString($levelTo);
            Assert::string($comune);
            Assert::string($memberFrom);
            Assert::nullOrString($memberTo);

            $rows[] = [
                'level_id' => (int) $levelId,
                'type' => $type,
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
