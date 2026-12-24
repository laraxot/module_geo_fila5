<?php

declare(strict_types=1);

namespace Modules\Geo\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use Modules\Geo\Models\Comune;

use function Safe\filemtime;
use function Safe\filesize;
use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\preg_replace_callback;

/**
 * Il valore e' il codice ISTAT a sei cifre di un comune del catalogo (`comuni-istat.json`).
 *
 * La sola regex sulle sei cifre accettava codici inesistenti: una rilevazione legata a un comune
 * che non c'e' non si aggrega per territorio (REQ-10, module_quaeris_fila5#143).
 *
 * Un modulo applicativo puo' dichiarare codici validi in piu' del catalogo statico (VIV-NT-A02-25,
 * base_quaeris_fila5#1284): l'elenco ufficiale dei Comuni applicato dal super-admin contiene anche
 * i Comuni nati dopo il catalogo (fusioni). Geo non conosce quell'elenco: lo riceve come chiusura,
 * letta solo quando un codice ben formato non e' nel catalogo e al massimo una volta per istanza.
 */
class ComuneIstatCode implements ValidationRule
{
    /**
     * I codici del catalogo, letti una volta: un import ne valida migliaia.
     *
     * @var array<string, true>|null
     */
    private static ?array $codes = null;

    private static ?string $codesStamp = null;

    /** @var array<string, true>|null codici dichiarati in piu' dal chiamante, letti alla prima necessita' */
    private ?array $alsoKnown = null;

    /**
     * @param  (\Closure(): iterable<mixed>)|null  $alsoKnownSource  codici validi anche se assenti dal catalogo statico
     */
    public function __construct(private readonly ?\Closure $alsoKnownSource = null)
    {
    }

    /**
     * @param  \Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        // Undicesimo giro #143: CSV e import Filament canonicalizzavano
        // gia' il valore (fullwidth/NBSP = stesso codice), la validazione
        // API no: lo stesso dato del gestore entrava da file e veniva
        // respinto 422 da API. La forma conservata resta quella canonica
        // (classificazione), qui si valida quella.
        $code = \is_string($value) ? self::canonicalDigits($value) : '';
        if (preg_match('/\A\d{6}\z/', $code) !== 1) {
            $fail('geo::validation.istat_code.format')->translate();

            return;
        }

        if (! isset(self::codes()[$code]) && ! $this->alsoKnows($code)) {
            $fail('geo::validation.istat_code.unknown')->translate();
        }
    }

    /**
     * Il codice canonico e' fra quelli dichiarati in piu' dal chiamante?
     */
    private function alsoKnows(string $code): bool
    {
        if ($this->alsoKnownSource === null) {
            return false;
        }
        $this->alsoKnown ??= self::codeSet(($this->alsoKnownSource)());

        return isset($this->alsoKnown[$code]);
    }

    /**
     * Da una lista grezza di codici all'insieme dei codici a sei cifre in forma canonica.
     * Le voci non stringa o malformate si scartano: non rendono valido niente.
     *
     * @param  iterable<mixed>  $codes
     * @return array<string, true>
     */
    public static function codeSet(iterable $codes): array
    {
        $set = [];
        foreach ($codes as $code) {
            if (! \is_string($code)) {
                continue;
            }
            $canonical = self::canonicalDigits($code);
            if (preg_match('/\A\d{6}\z/', $canonical) === 1) {
                $set[$canonical] = true;
            }
        }

        return $set;
    }

    /**
     * Il codice e' un comune del catalogo? Per chi deve decidere se un codice
     * gia' presente e' classificato o da correggere (copertura #138,
     * risoluzione manuale #144), senza rileggere il catalogo a ogni riga.
     */
    public static function knows(string $code): bool
    {
        // Anche una riga legacy con NBSP/fullwidth e' classificata:
        // senza, l'azione di assegnazione manuale la mostrava come da
        // correggere e il piano la calpestava (undicesimo giro #143).
        return isset(self::codes()[self::canonicalDigits($code)]);
    }

    /**
     * Codice numerico in forma canonica prima di padding e confronto:
     * NFKC (cifre fullwidth = stesse cifre), caratteri di formato
     * rimossi, bordi Unicode ripuliti. Ottavo giro #143/#142:
     * l'intestazione CSV era gia' normalizzata cosi', ma il valore
     * `istat_code` fullwidth/NBSP veniva scartato e il territorio si
     * perdeva per la stessa scrittura tollerata in intestazione.
     * Non allarga: cio' che resta non-cifre resta invalido a valle.
     */
    public static function canonicalDigits(string $value): string
    {
        if (mb_check_encoding($value, 'UTF-8') && class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($value, \Normalizer::FORM_KC);
            if (is_string($normalized)) {
                $value = $normalized;
            }
        }
        $value = preg_replace('/\p{Cf}+/u', '', $value) ?? $value;
        // D81 #138: selettori di variazione e CGJ (Mn, non Cf) e glifi
        // bianchi (braille blank, hangul filler) sopravvivevano: un
        // codice con VS16 era invalido e un valore di soli glifi
        // bianchi non era vuoto. Stessa pulizia delle etichette Pulse.
        $value = preg_replace('/[\x{034F}\x{FE00}-\x{FE0F}\x{E0100}-\x{E01EF}]+/u', '', $value) ?? $value;
        $value = preg_replace('/[\x{115F}\x{1160}\x{2800}\x{3164}\x{FFA0}]+/u', ' ', $value) ?? $value;
        $value = self::asciiDigits($value);

        // Cluster BZ #83: bordi di soli spazi/Zs (NBSP compreso), non
        // controlli: un CAP con a-capo finale non e' lo stesso CAP.
        return preg_replace('/\A[ \p{Z}]+|[ \p{Z}]+\z/u', '', $value) ?? trim($value);
    }

    /**
     * Cifre decimali Unicode in ASCII (dodicesimo giro #143): NFKC
     * univa le fullwidth, ma le arabo-indiche (e ogni altro blocco
     * `\p{Nd}`) restavano un codice diverso e venivano respinte,
     * mentre sono le stesse cifre per chi le scrive. Solo le cifre:
     * il resto del testo non si tocca, cosi' chi deve ancora vedere
     * caratteri di formato (codice livello) continua a vederli.
     */
    public static function asciiDigits(string $value): string
    {
        if (! mb_check_encoding($value, 'UTF-8') || ! class_exists(\IntlChar::class)) {
            return $value;
        }

        return preg_replace_callback(
            '/\p{Nd}/u',
            static function (array $match): string {
                $digit = $match[0] ?? null;

                return is_string($digit) ? (string) (int) \IntlChar::getNumericValue($digit) : '';
            },
            $value,
        ) ?? $value;
    }

    /**
     * @return array<string, true>
     */
    private static function codes(): array
    {
        // La cache segue il file catalogo: un override o un aggiornamento del
        // catalogo in un worker lungo non deve tenere veri i codici vecchi.
        $path = (new Comune)->getJsonFile();
        try {
            $stamp = $path.'|'.(is_file($path) ? filemtime($path).'|'.filesize($path) : 'missing');
        } catch (\Throwable) {
            $stamp = $path.'|missing';
        }
        if (self::$codes === null || self::$codesStamp !== $stamp) {
            $seen = [];
            $duplicated = [];
            foreach (Comune::query()->pluck('codice') as $code) {
                // Stessa regola della copertura (#138): solo sei cifre, e un
                // codice elencato due volte e' ambiguo alla sorgente.
                if (! \is_string($code) || preg_match('/\A\d{6}\z/', $code) !== 1) {
                    continue;
                }
                if (isset($seen[$code])) {
                    $duplicated[$code] = true;
                }
                $seen[$code] = true;
            }
            self::$codes = array_diff_key($seen, $duplicated);
            self::$codesStamp = $stamp;
        }

        return self::$codes;
    }
}
