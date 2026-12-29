<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\Comune;
use Modules\Geo\Rules\ComuneIstatCode;
use Modules\Geo\Support\TerritorialRowsValidator;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * I comuni del catalogo che a una data non stanno in nessun livello di un tipo (REQ-11,
 * laraxot/module_quaeris_fila5#142): «un comune non assegnato a nessun livello e' un dato visibile, non un
 * silenzio». Con la tabella vuota sono TUTTI i comuni, ed e' la risposta giusta: nessun perimetro e' stato caricato.
 */
final class ListUnassignedComuniAction
{
    use QueueableAction;

    public function __construct(private readonly GetPerimeterAtDateAction $perimeter)
    {
    }

    /**
     * Il tipo chiesto, nella forma canonica dell'import (minuscolo senza
     * spazi). Un tipo riservato (`comune`, `provincia`, `regione`) sta nel
     * catalogo ISTAT: i suoi non assegnati sarebbero tutti i comuni, un
     * buco falso (quinto giro #142). Invalido o riservato: errore nominato.
     */
    public static function normalizeType(string $type): string
    {
        // Fullwidth come nell'import perimetri (dodicesimo giro #145):
        // lo stesso tipo non e' invalido solo per la scrittura.
        $type = TerritorialRowsValidator::canonicalLevelType($type);
        if (preg_match('/\A[a-z][a-z0-9_]{1,31}\z/', $type) !== 1
            || in_array($type, TerritorialRowsValidator::RESERVED_TYPES, true)) {
            throw new \InvalidArgumentException(
                'Tipo di livello non valido: usare un tipo configurabile (es. ato, distretto); comune, provincia e regione stanno nel catalogo ISTAT.'
            );
        }

        return $type;
    }

    /**
     * @return list<array{codice: string, nome: string}>
     */
    public function execute(string $type, string $date): array
    {
        $type = self::normalizeType($type);
        $assigned = array_keys(GetPerimeterAtDateAction::levelsByComune($this->perimeter->execute($date, $type)));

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
        // Confronto canonico a sei cifre: un'appartenenza scritta a mano con
        // 1001 assegna 001001, non lo lascia anche fra i non assegnati.
        $assigned = array_flip(array_map(self::canonical(...), $assignedCodes));

        return array_values(array_filter(
            $catalog,
            static fn (array $comune): bool => ! isset($assigned[self::canonical($comune['codice'])]),
        ));
    }

    private static function canonical(string $code): string
    {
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
}
