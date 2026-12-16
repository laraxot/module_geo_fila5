<?php

declare(strict_types=1);

namespace Modules\Geo\Actions;

use Illuminate\Support\Collection;
use Modules\Geo\Datas\ComuneByCapResult;
use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * Ricava comuni candidati da CAP (module_quaeris_fila5#144).
 *
 * Un CAP può coprire più comuni: restituisce lista ordinata, non un unico match forzato.
 * Indirizzo testuale non è risolto qui (richiederebbe geocoder esterno).
 */
final class GetComuneByCapAction
{
    use QueueableAction;

    /**
     * @return Collection<int, Comune>
     */
    public function execute(string $cap): Collection
    {
        $normalized = self::normalizeCap($cap);
        if ($normalized === '') {
            return collect();
        }

        return Comune::all()
            ->filter(static function (Comune $comune) use ($normalized): bool {
                // Confronto esatto sul singolo CAP, mai str_contains sul testo
                // (module_quaeris_fila5#144): una sequenza a cavallo fra due
                // CAP concatenati non e' una corrispondenza.
                $caps = $comune->cap;
                if (is_string($caps)) {
                    $caps = preg_split('/\D+/', $caps);
                }
                if (! is_array($caps)) {
                    return false;
                }
                foreach ($caps as $value) {
                    if (! is_scalar($value)) {
                        continue;
                    }
                    $candidate = preg_replace('/\D+/', '', (string) $value) ?? '';
                    if ($candidate !== '' && strlen($candidate) <= 5
                        && str_pad($candidate, 5, '0', STR_PAD_LEFT) === $normalized) {
                        return true;
                    }
                }

                return false;
            })
            ->sortBy(static fn (Comune $c): string => (string) ($c->nome ?? ''))
            ->values();
    }

    /**
     * Codice ISTAT a 6 cifre se e solo se il CAP risolve un unico comune.
     */
    public function uniqueIstatCode(string $cap): ?string
    {
        $matches = $this->execute($cap);
        if ($matches->count() !== 1) {
            return null;
        }

        $codice = $matches->first()?->codice;
        if (! is_string($codice) || $codice === '') {
            return null;
        }

        return str_pad($codice, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Classifica un CAP con esito tassonomizzato e tracciabile (module_quaeris_fila5#144):
     * `unique` (un solo comune: codice assegnato), `ambiguous` (piu' comuni: nessun codice,
     * candidati per la risoluzione manuale, mai il primo a caso), `not_found` (nessun comune
     * o CAP non valido). Regola e fonte stanno nell'esito: e' un dato di gara, va difeso.
     * Nessuna chiamata esterna: la corrispondenza viene dal catalogo locale.
     */
    public function classify(string $cap): ComuneByCapResult
    {
        $normalized = self::normalizeCap($cap);
        $matches = $normalized === '' ? collect() : $this->execute($cap);

        $candidates = [];
        foreach ($matches as $comune) {
            $candidates[] = [
                'codice' => (string) ($comune->codice ?? ''),
                'nome' => (string) ($comune->nome ?? ''),
            ];
        }

        $outcome = match (true) {
            $matches->count() === 1 => ComuneByCapResult::OUTCOME_UNIQUE,
            $matches->count() > 1 => ComuneByCapResult::OUTCOME_AMBIGUOUS,
            default => ComuneByCapResult::OUTCOME_NOT_FOUND,
        };

        $istatCode = null;
        if ($outcome === ComuneByCapResult::OUTCOME_UNIQUE) {
            $codice = (string) ($matches->first()->codice ?? '');
            if ($codice !== '') {
                $istatCode = str_pad($codice, 6, '0', STR_PAD_LEFT);
            }
        }

        return new ComuneByCapResult(
            cap: $normalized,
            outcome: $outcome,
            istatCode: $istatCode,
            candidates: $candidates,
            rule: ComuneByCapResult::RULE_CAP,
            source: ComuneByCapResult::SOURCE_COMUNE_CATALOG,
        );
    }

    /**
     * Prime 5 cifre dell'input; stringa vuota se le cifre sono meno di 5.
     */
    private static function normalizeCap(string $cap): string
    {
        $digits = preg_replace('/\D+/', '', $cap) ?? '';
        if (strlen($digits) < 5) {
            return '';
        }

        return substr($digits, 0, 5);
    }
}
