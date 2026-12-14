<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

/**
 * Per ogni comune del catalogo, la sua provincia e la sua regione (`{codice, nome}`), indicizzati per
 * `Comune.codice` (stringa di sei cifre). Serve a risalire dal comune ai livelli superiori senza una seconda
 * gerarchia: il catalogo e' l'unica fonte (laraxot/module_quaeris_fila5#141).
 *
 * Una riga senza provincia o senza regione utilizzabile resta fuori: un comune senza livello superiore e'
 * un dato che chi aggrega deve vedere come «non assegnato», non un codice vuoto.
 */
final class ListComuniHierarchyAction
{
    use QueueableAction;

    /**
     * @return array<string, array{nome: string, provincia: array{codice: string, nome: string}, regione: array{codice: string, nome: string}}>
     */
    public function execute(): array
    {
        $hierarchy = [];
        foreach (Comune::query()->get() as $comune) {
            $codice = $comune->codice;
            $provincia = self::unit($comune->provincia);
            $regione = self::unit($comune->regione);
            if (! is_string($codice) || $provincia === null || $regione === null) {
                continue;
            }

            $hierarchy[$codice] = ['nome' => (string) $comune->nome, 'provincia' => $provincia, 'regione' => $regione];
        }

        return $hierarchy;
    }

    /**
     * @return array{codice: string, nome: string}|null
     */
    private static function unit(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $codice = $value['codice'] ?? null;
        $nome = $value['nome'] ?? null;
        if (! is_scalar($codice) || ! is_scalar($nome) || (string) $codice === '') {
            return null;
        }

        return ['codice' => (string) $codice, 'nome' => (string) $nome];
    }
}
