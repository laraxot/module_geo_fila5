<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Illuminate\Database\Connection;
use Modules\Geo\Models\Comune;
use Modules\Geo\Models\TerritorialLevel;
use Modules\Geo\Models\TerritorialLevelMember;
use Modules\Geo\Support\TerritorialCsv;
use Modules\Geo\Support\TerritorialRowsValidator;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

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
 * Senza `$apply` e' una prova (dry-run): stesso controllo, nessuna scrittura. Questa Action non porta nessun
 * perimetro: la tabella resta vuota finche' qualcuno con una fonte dichiarata non carica un file.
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

        Assert::inArray($kind, ['levels', 'members'], 'Il formato dei perimetri e\' `levels` o `members`.');

        if ($kind === 'levels') {
            $parsed = TerritorialCsv::parse($csvContent, TerritorialRowsValidator::LEVEL_COLUMNS);
            $result = TerritorialRowsValidator::levels($parsed['rows'], $this->existingLevels(), $source);

            return $this->report(
                $kind,
                $apply,
                [...$parsed['rejected'], ...$result['rejected']],
                array_map(static fn (array $row): string => $row['action'], $result['rows']),
                function () use ($result, $source): void {
                    foreach ($result['rows'] as $row) {
                        $this->writeLevel($row['action'], $row['level'], $source);
                    }
                },
            );
        }

        $parsed = TerritorialCsv::parse($csvContent, TerritorialRowsValidator::MEMBER_COLUMNS);
        $levels = $this->existingLevels();
        $result = TerritorialRowsValidator::members($parsed['rows'], $levels, $this->existingMembers($levels), $this->catalogCodes(), $source);

        return $this->report(
            $kind,
            $apply,
            [...$parsed['rejected'], ...$result['rejected']],
            array_map(static fn (array $row): string => $row['action'], $result['rows']),
            function () use ($result, $source): void {
                foreach ($result['rows'] as $row) {
                    $this->writeMember($row['action'], $row['level_id'], $row['comune_code'], $row['valid_from'], $row['valid_to'], $source);
                }
            },
        );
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
            TerritorialLevel::query()
                ->where('type', $level['type'])
                ->where('code', $level['code'])
                ->where('valid_from', $level['valid_from'])
                // Senza fonte nuova la correzione non cancella quella gia' scritta.
                ->update(['name' => $level['name'], 'valid_to' => $level['valid_to'], ...($source === null ? [] : ['source' => $source])]);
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
            TerritorialLevelMember::query()
                ->where('territorial_level_id', $levelId)
                ->where('comune_code', $comuneCode)
                ->where('valid_from', $validFrom)
                // Senza fonte nuova la correzione non cancella quella gia' scritta.
                ->update(['valid_to' => $validTo, ...($source === null ? [] : ['source' => $source])]);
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
     * @return list<array{level_id: int, type: string, code: string, comune_code: string, source: string|null, valid_from: string, valid_to: string|null}>
     */
    private function existingMembers(array $levels): array
    {
        $byId = [];
        foreach ($levels as $level) {
            $byId[$level['id']] = $level;
        }

        $members = [];
        foreach (TerritorialLevelMember::query()->get() as $member) {
            $level = $byId[$member->territorial_level_id] ?? null;
            if ($level === null) {
                // Un'appartenenza senza il suo livello non puo' collidere con niente: la tabella e' incoerente
                // e non la nascondo scrivendoci sopra, la salto nel controllo e basta.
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

        return $members;
    }

    private function connection(): Connection
    {
        $connection = (new TerritorialLevel)->getConnection();
        Assert::isInstanceOf($connection, Connection::class);

        return $connection;
    }
}
