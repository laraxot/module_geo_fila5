<?php

declare(strict_types=1);

namespace Modules\Geo\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use Modules\Geo\Models\Comune;

use function Safe\preg_match;

/**
 * Il valore e' il codice ISTAT a sei cifre di un comune del catalogo (`comuni-istat.json`).
 *
 * La sola regex sulle sei cifre accettava codici inesistenti: una rilevazione legata a un comune
 * che non c'e' non si aggrega per territorio (REQ-10, module_quaeris_fila5#143).
 */
class ComuneIstatCode implements ValidationRule
{
    /**
     * I codici del catalogo, letti una volta: un import ne valida migliaia.
     *
     * @var array<string, true>|null
     */
    private static ?array $codes = null;

    /**
     * @param  \Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (! \is_string($value) || preg_match('/\A\d{6}\z/', $value) !== 1) {
            $fail('geo::validation.istat_code.format')->translate();

            return;
        }

        if (! isset(self::codes()[$value])) {
            $fail('geo::validation.istat_code.unknown')->translate();
        }
    }

    /**
     * Il codice e' un comune del catalogo? Per chi deve decidere se un codice
     * gia' presente e' classificato o da correggere (copertura #138,
     * risoluzione manuale #144), senza rileggere il catalogo a ogni riga.
     */
    public static function knows(string $code): bool
    {
        return isset(self::codes()[$code]);
    }

    /**
     * @return array<string, true>
     */
    private static function codes(): array
    {
        if (self::$codes === null) {
            $codes = [];
            foreach (Comune::query()->pluck('codice') as $code) {
                if (\is_string($code)) {
                    $codes[$code] = true;
                }
            }
            self::$codes = $codes;
        }

        return self::$codes;
    }
}
