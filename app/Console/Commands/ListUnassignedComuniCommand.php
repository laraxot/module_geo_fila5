<?php

declare(strict_types=1);

namespace Modules\Geo\Console\Commands;

use Illuminate\Console\Command;
use Modules\Geo\Actions\Territory\ListUnassignedComuniAction;
use Modules\Geo\Support\ValidityPeriod;

/**
 * I comuni che a una data non stanno in nessun livello di un tipo: un comune senza livello e' un dato visibile
 * (laraxot/module_quaeris_fila5#142). Sola lettura.
 */
final class ListUnassignedComuniCommand extends Command
{
    protected $signature = 'geo:territory:unassigned
                            {type : Tipo di livello (es. ato)}
                            {--date= : Data di riferimento Y-m-d (default: oggi)}
                            {--limit=50 : Quanti comuni elencare (il conteggio e\' sempre completo)}';

    protected $description = 'Elenca i comuni del catalogo non assegnati a nessun livello di un tipo, a una data';

    public function handle(ListUnassignedComuniAction $unassigned): int
    {
        $typeArgument = $this->argument('type');
        try {
            $type = ListUnassignedComuniAction::normalizeType(is_string($typeArgument) ? $typeArgument : '');
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        $dateOption = $this->option('date');
        $date = is_string($dateOption) && $dateOption !== '' ? $dateOption : date('Y-m-d');
        if (! ValidityPeriod::isDate($date)) {
            $this->error("Data non valida (atteso Y-m-d): {$date}");

            return self::FAILURE;
        }

        $comuni = $unassigned->execute($type, $date);
        $this->line(sprintf('Comuni non assegnati a un livello "%s" al %s: %d.', $type, $date, count($comuni)));

        foreach (array_slice($comuni, 0, max(0, (int) $this->option('limit'))) as $comune) {
            $this->line($comune['codice'].' '.$comune['nome']);
        }

        return self::SUCCESS;
    }
}
