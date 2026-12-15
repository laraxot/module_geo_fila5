<?php

declare(strict_types=1);

namespace Modules\Geo\Actions;

use Illuminate\Support\Collection;
use Modules\Geo\Models\Comune;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_replace;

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
        $normalized = preg_replace('/\D+/', '', $cap) ?? '';
        if (strlen($normalized) < 5) {
            return collect();
        }

        $normalized = substr($normalized, 0, 5);

        return Comune::all()
            ->filter(static function (Comune $comune) use ($normalized): bool {
                $caps = $comune->cap;
                if (is_string($caps)) {
                    return str_contains($caps, $normalized);
                }
                if (! is_array($caps)) {
                    return false;
                }
                foreach ($caps as $value) {
                    if (is_string($value) && str_contains($value, $normalized)) {
                        return true;
                    }
                    if (is_scalar($value) && str_contains((string) $value, $normalized)) {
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
}
