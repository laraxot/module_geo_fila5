<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

/**
 * I comuni del catalogo che a una data non stanno in nessun livello di un tipo (REQ-11,
 * laraxot/module_quaeris_fila5#142): «un comune non assegnato a nessun livello e' un dato visibile, non un
 * silenzio». Con la tabella vuota sono TUTTI i comuni, ed e' la risposta giusta: nessun perimetro e' stato caricato.
 */
final class ListUnassignedComuniAction
{
    use QueueableAction;

    public function __construct(private readonly ResolvePerimeterAtDateAction $perimeter) {}

    /**
     * @return list<array{codice: string, nome: string}>
     */
    public function execute(string $type, string $date): array
    {
        $assigned = array_keys(ResolvePerimeterAtDateAction::levelsByComune($this->perimeter->execute($date, $type)));

        $catalog = [];
        foreach (Comune::query()->get() as $comune) {
            if (is_string($comune->codice) && is_string($comune->nome)) {
                $catalog[] = ['codice' => $comune->codice, 'nome' => $comune->nome];
            }
        }

        return self::diff($catalog, $assigned);
    }

    /**
     * @param  list<array{codice: string, nome: string}>  $catalog
     * @param  list<string>  $assignedCodes
     * @return list<array{codice: string, nome: string}>
     */
    public static function diff(array $catalog, array $assignedCodes): array
    {
        $assigned = array_flip($assignedCodes);

        return array_values(array_filter(
            $catalog,
            static fn (array $comune): bool => ! isset($assigned[$comune['codice']]),
        ));
    }
}
