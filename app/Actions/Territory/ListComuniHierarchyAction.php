<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Territory;

use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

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
        $duplicated = [];
        foreach (Comune::query()->get() as $comune) {
            $codice = $comune->codice;
            $provincia = self::unit($comune->provincia);
            $regione = self::unit($comune->regione);
            $nome = $comune->nome;
            if (! is_string($codice) || preg_match('/\A\d{6}\z/', $codice) !== 1
                || ! is_string($nome) || trim($nome) === ''
                || $provincia === null || $regione === null) {
                continue;
            }
            // Codice duplicato: l'ultima riga non vince in silenzio (#138).
            // Come nella copertura, quel comune resta non assegnato finche'
            // il catalogo non e' ripulito.
            if (isset($hierarchy[$codice]) || isset($duplicated[$codice])) {
                unset($hierarchy[$codice]);
                $duplicated[$codice] = true;

                continue;
            }

            $hierarchy[$codice] = ['nome' => trim($nome), 'provincia' => $provincia, 'regione' => $regione];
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
        if ((! is_string($codice) && ! is_int($codice)) || ! is_string($nome)
            || trim((string) $codice) === '' || trim($nome) === '') {
            return null;
        }

        return ['codice' => trim((string) $codice), 'nome' => trim($nome)];
    }
}
