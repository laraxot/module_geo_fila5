<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Geo\Rules\ComuneIstatCode;

use function Safe\preg_replace;

/**
 * Modello unico readonly per i comuni italiani (Facade pattern).
 *
 * Implementa il pattern Facade per fornire un'interfaccia unificata a tutti i dati geografici:
 * regioni, province, città, CAP, codici ISTAT, ecc.
 * Tutti i dati sono estratti dal catalogo dei comuni risolto da
 * `GetItalianMunicipalitiesPathAction` (l'unico resolver, #146) e gestiti
 * tramite metodi statici.
 * Include un sistema di caching multilivello per ottimizzare le performance.
 *
 * @see GeoJsonModel Classe base per l'accesso ai dati JSON
 * @see docs/consolidamento-modelli-geografici.md Analisi comparativa della struttura
 * @see docs/comune-unificazione-analisi.md Analisi dell'unificazione dei modelli
 * @see docs/geo-json-model.md Documentazione tecnica del modello base
 */
/**
 * @mixin Builder<*>
 */
class ComuneJson extends GeoJsonModel
{
    /**
     * Cache duration in seconds (1 week).
     */
    protected const int CACHE_TTL = 604800;

    /**
     * Chiave cache derivata legata all'impronta del catalogo (D71,
     * #146): senza, regioni/province/ricerche restavano quelle del
     * catalogo precedente fino a una settimana dopo un aggiornamento.
     */
    private static function cacheKey(string $suffix): string
    {
        return 'geo_'.static::catalogCacheStamp().'_'.$suffix;
    }

    /**
     * Codice regione/provincia/CAP in forma canonica (D84, #146):
     * fullwidth, cifre Nd e bordi NBSP sono lo stesso codice che
     * ComuneIstatCode valida; cercarlo grezzo restituiva vuoto.
     */
    private static function canonicalCode(string $code): string
    {
        return ComuneIstatCode::canonicalDigits($code);
    }

    /**
     * Nome comune canonico per ricerca/confronto: NFKC, invisibili via,
     * accenti ripiegati, apostrofo tipografico e trattino equivalenti,
     * spazi compattati, minuscolo (D109, #146: «forli» non trovava
     * Forli' con accento e «sant'angelo» con apostrofo tipografico
     * non trovava Sant'Angelo, mentre la stessa forma equivalente di
     * codice era gia' canonica ovunque).
     */
    private static function canonicalName(string $name): string
    {
        if (! mb_check_encoding($name, 'UTF-8')) {
            return '';
        }
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($name, \Normalizer::FORM_KC);
            $name = is_string($normalized) ? $normalized : $name;
            $decomposed = \Normalizer::normalize($name, \Normalizer::FORM_D);
            $name = is_string($decomposed) ? $decomposed : $name;
            $name = preg_replace('/\p{Mn}+/u', '', $name);
        }
        $name = preg_replace('/\p{Cf}+/u', '', $name);
        $name = strtr($name, ["\u{2019}" => "'", "\u{2018}" => "'", '`' => "'", "\u{00B4}" => "'"]);
        $name = preg_replace('/[-\x{2010}-\x{2015}]+/u', ' ', $name);
        $name = preg_replace('/[\p{Z}\s]+/u', ' ', $name);

        return mb_strtolower(trim($name));
    }

    /**
     * Get all comuni with their complete data.
     *
     * @return Collection<int, array{
     *     nome: string,
     *     codice: string,
     *     regione: array{codice: string, nome: string},
     *     provincia: array{codice: string, nome: string},
     *     cap: array<int, string>,
     *     codiceCatastale: string,
     *     popolazione: int
     * }>
     */
    #[\Override]
    public static function all(): Collection
    {
        /** @var Collection<int, array{
         *     nome: string,
         *     codice: string,
         *     regione: array{codice: string, nome: string},
         *     provincia: array{codice: string, nome: string},
         *     cap: array<int, string>,
         *     codiceCatastale: string,
         *     popolazione: int
         * }> $all */
        $all = static::loadData();

        return $all;
    }

    /**
     * Get comuni by region code.
     *
     * @return Collection<int, array{
     *     nome: string,
     *     codice: string,
     *     regione: array{codice: string, nome: string},
     *     provincia: array{codice: string, nome: string},
     *     cap: array<int, string>,
     *     codiceCatastale: string,
     *     popolazione: int
     * }>
     */
    public static function byRegion(string $regionCode): Collection
    {
        $regionCode = self::canonicalCode($regionCode);
        $cacheKey = self::cacheKey("region_{$regionCode}");

        /** @var Collection<int, array{
         *     nome: string,
         *     codice: string,
         *     regione: array{codice: string, nome: string},
         *     provincia: array{codice: string, nome: string},
         *     cap: array<int, string>,
         *     codiceCatastale: string,
         *     popolazione: int
         * }> $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, static function () use ($regionCode): Collection {
            return static::all()
                ->where('regione.codice', $regionCode)
                ->sortBy('nome')
                ->values();
        });

        return $result;
    }

    /**
     * Get comuni by province code.
     *
     * @return Collection<int, array{
     *     nome: string,
     *     codice: string,
     *     regione: array{codice: string, nome: string},
     *     provincia: array{codice: string, nome: string},
     *     cap: array<int, string>,
     *     codiceCatastale: string,
     *     popolazione: int
     * }>
     */
    public static function byProvince(string $provinceCode): Collection
    {
        $provinceCode = self::canonicalCode($provinceCode);
        $cacheKey = self::cacheKey("province_{$provinceCode}");

        /** @var Collection<int, array{
         *     nome: string,
         *     codice: string,
         *     regione: array{codice: string, nome: string},
         *     provincia: array{codice: string, nome: string},
         *     cap: array<int, string>,
         *     codiceCatastale: string,
         *     popolazione: int
         * }> $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, static function () use ($provinceCode) {
            return static::all()
                ->where('provincia.codice', $provinceCode)
                ->sortBy('nome')
                ->values();
        });

        return $result;
    }

    /**
     * Get all comuni by name (case insensitive partial match).
     *
     * @param  string  $name  Nome parziale del comune da cercare
     * @param  int  $limit  Numero massimo di risultati (0 = nessun limite)
     * @return Collection<int, array{
     *     nome: string,
     *     codice: string,
     *     regione: array{codice: string, nome: string},
     *     provincia: array{codice: string, nome: string},
     *     cap: array<int, string>,
     *     codiceCatastale: string,
     *     popolazione: int
     * }> Comuni che corrispondono alla ricerca
     */
    public static function searchByName(string $name, int $limit = 0): Collection
    {
        $name = self::canonicalName((string) $name);
        // D109 (#146): nome canonico vuoto (zero-width, NBSP, soli
        // invisibili) e' nessuna ricerca, non tutti i comuni:
        // str_contains con '' matchava ogni riga e la validazione
        // comune_nome passava per un valore invisibile (fail-open).
        if ($name === '') {
            return new Collection;
        }
        $cacheKey = self::cacheKey('search_'.md5($name).'_'.$limit);

        /** @var Collection<int, array{
         *     nome: string,
         *     codice: string,
         *     regione: array{codice: string, nome: string},
         *     provincia: array{codice: string, nome: string},
         *     cap: array<int, string>,
         *     codiceCatastale: string,
         *     popolazione: int
         * }> $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, static function () use ($name, $limit) {
            $results = static::all()
                ->filter(static fn (array $item): bool => str_contains(self::canonicalName(self::getComuneName($item)), $name))
                ->sortBy('nome');

            return $limit > 0 ? $results->take($limit)->values() : $results->values();
        });

        return $result;
    }

    /**
     * Get comuni by CAP.
     *
     * @return Collection<int, array{
     *     nome: string,
     *     codice: string,
     *     regione: array{codice: string, nome: string},
     *     provincia: array{codice: string, nome: string},
     *     cap: array<int, string>,
     *     codiceCatastale: string,
     *     popolazione: int
     * }>
     */
    public static function byCap(string $cap): Collection
    {
        $cap = self::canonicalCode($cap);
        /** @var Collection<int, array{
         *     nome: string,
         *     codice: string,
         *     regione: array{codice: string, nome: string},
         *     provincia: array{codice: string, nome: string},
         *     cap: array<int, string>,
         *     codiceCatastale: string,
         *     popolazione: int
         * }> $filtered */
        $filtered = static::all()
            ->filter(static fn (array $item): bool => \in_array($cap, self::getCapList($item), true))
            ->sortBy('nome')
            ->values();

        return $filtered;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private static function getComuneName(array $item): string
    {
        $name = $item['nome'] ?? null;

        return \is_string($name) ? $name : '';
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<int, string>
     */
    private static function getCapList(array $item): array
    {
        $capList = $item['cap'] ?? null;

        if (! \is_array($capList)) {
            return [];
        }

        return array_values(array_filter($capList, 'is_string'));
    }

    /**
     * Get all regions with their codes and names.
     *
     * @return Collection<string, string> [code => name]
     */
    public static function allRegions(): Collection
    {
        /** @var Collection<string, string> $result */
        $result = Cache::remember(self::cacheKey('all_regions'), self::CACHE_TTL, fn () => static::all()
            ->pluck('regione.nome', 'regione.codice')
            ->unique()
            ->sort());

        return $result;
    }

    /**
     * Get all provinces with their codes and names.
     *
     * @return Collection<string, string> [code => name]
     */
    public static function allProvinces(): Collection
    {
        /** @var Collection<string, string> $result */
        $result = Cache::remember(self::cacheKey('all_provinces'), self::CACHE_TTL, fn () => static::all()
            ->pluck('provincia.nome', 'provincia.codice')
            ->unique()
            ->sort());

        return $result;
    }

    /**
     * Get all provinces for a specific region.
     *
     * @return Collection<string, string> [code => name]
     */
    public static function getProvincesByRegion(string $regionCode): Collection
    {
        $regionCode = self::canonicalCode($regionCode);
        $cacheKey = self::cacheKey("region_{$regionCode}_provinces");

        /** @var Collection<string, string> $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, fn () => static::all()
            ->where('regione.codice', $regionCode)
            ->pluck('provincia.nome', 'provincia.codice')
            ->unique()
            ->sort());

        return $result;
    }

    /**
     * Get all CAPs for a specific city.
     *
     * @return Collection<int, string> List of CAP codes for the city
     */
    public static function getCapsByCity(string $cityName): Collection
    {
        $canonicalCity = self::canonicalName($cityName);
        /** @var Collection<int, string> $result */
        $result = static::all()
            ->filter(static fn (array $item): bool => self::canonicalName(self::getComuneName($item)) === $canonicalCity)
            ->pluck('cap')
            ->flatten()
            ->unique()
            ->sort()
            ->values();

        return $result;
    }

    /**
     * Clear all cached data.
     *
     * @param  bool  $verbose  Se true, restituisce la lista delle chiavi di cache eliminate
     * @return array<int, string>|null Lista delle chiavi di cache eliminate se $verbose è true
     */
    public static function clearCache(bool $verbose = false): ?array
    {
        $clearedKeys = [];

        // Chiavi base
        $baseKeys = [self::cacheKey('all_regions'), self::cacheKey('all_provinces')];
        foreach ($baseKeys as $key) {
            Cache::forget($key);
            $clearedKeys[] = $key;
        }

        // Chiavi specifiche per regione
        static::allRegions()->keys()
            ->each(static function (string $code) use (&$clearedKeys): void {
                $keys = [self::cacheKey("region_{$code}"), self::cacheKey("region_{$code}_provinces")];
                foreach ($keys as $key) {
                    Cache::forget($key);
                    $clearedKeys[] = $key;
                }
            });

        // Chiavi specifiche per provincia
        static::allProvinces()->keys()
            ->each(static function (string $code) use (&$clearedKeys): void {
                $key = self::cacheKey("province_{$code}");
                Cache::forget($key);
                $clearedKeys[] = $key;
            });

        // Nota: La pulizia delle chiavi di pattern matching è limitata
        // poiché non tutti i driver di cache supportano la ricerca per pattern
        // Le chiavi di ricerca più comuni vengono gestite esplicitamente
        $searchPatterns = [
            'geo_search_', // Ricerche generiche
            'geo_valid_cap_', // Validazione CAP
        ];

        // Puliamo alcune chiavi di ricerca comuni per essere sicuri
        foreach ($searchPatterns as $pattern) {
            for ($i = 0; $i < 10; $i++) {
                $testKey = $pattern.md5((string) $i);
                Cache::forget($testKey);
            }
        }

        return $verbose ? $clearedKeys : null;
    }

    /**
     * Verifica se il CAP esiste nel database.
     *
     * @param  string  $cap  CAP da verificare
     * @return bool True se il CAP esiste, false altrimenti
     */
    public static function isValidCap(string $cap): bool
    {
        $cap = self::canonicalCode($cap);
        $cacheKey = self::cacheKey("valid_cap_{$cap}");

        /** @var bool $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, static fn (): bool => static::byCap($cap)->isNotEmpty());

        return $result;
    }

    /**
     * Ottiene la gerarchia completa per un comune (regione, provincia, comune, cap).
     *
     * @param  string  $comuneNome  Nome esatto del comune
     * @return array{
     *     regione: array{codice: string, nome: string}|null,
     *     provincia: array{codice: string, nome: string}|null,
     *     comune: array{
     *         nome: string,
     *         codice: string|null,
     *         codiceCatastale: string|null,
     *         popolazione: int|null
     *     },
     *     cap: array<int, string>
     * }|null Gerarchia completa o null se il comune non esiste
     */
    public static function getGerarchia(string $comuneNome): ?array
    {
        $comuneNome = self::canonicalName($comuneNome);
        $cacheKey = self::cacheKey('gerarchia_'.md5($comuneNome));

        /** @var array{
         *     regione: array{codice: string, nome: string}|null,
         *     provincia: array{codice: string, nome: string}|null,
         *     comune: array{
         *         nome: string,
         *         codice: string|null,
         *         codiceCatastale: string|null,
         *         popolazione: int|null
         *     },
         *     cap: array<int, string>
         * }|null $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, static function () use ($comuneNome) {
            /** @var array{
             *     nome: string,
             *     codice: string,
             *     regione: array{codice: string, nome: string},
             *     provincia: array{codice: string, nome: string},
             *     cap: array<int, string>,
             *     codiceCatastale: string,
             *     popolazione: int
             * }|null $comune */
            $comune = static::searchByName($comuneNome, 1)->first();

            if (! $comune) {
                return;
            }

            return [
                'regione' => $comune['regione'],
                'provincia' => $comune['provincia'],
                'comune' => [
                    'nome' => $comune['nome'],
                    'codice' => $comune['codice'],
                    'codiceCatastale' => $comune['codiceCatastale'],
                    'popolazione' => $comune['popolazione'],
                ],
                'cap' => $comune['cap'] ?? [],
            ];
        });

        return $result;
    }

    /**
     * Restituisce regole di validazione Laravel per form geografici.
     *
     * @param  bool  $required  Se true, tutti i campi sono obbligatori
     * @return array<string, array<int, mixed>> Regole di validazione
     */
    public static function getValidationRules(bool $required = true): array
    {
        $requiredRule = $required ? 'required' : 'nullable';

        return [
            'regione_codice' => [
                $requiredRule,
                'string',
                static function (string $_attribute, mixed $value, \Closure $fail): void {
                    if (\is_string($value) && ! static::allRegions()->has(self::canonicalCode($value))) {
                        $fail('La regione selezionata non è valida.');
                    }
                },
            ],
            'provincia_codice' => [
                $requiredRule,
                'string',
                static function (string $_attribute, mixed $value, \Closure $fail): void {
                    if (\is_string($value) && ! static::allProvinces()->has(self::canonicalCode($value))) {
                        $fail('La provincia selezionata non è valida.');
                    }
                },
            ],
            'comune_nome' => [
                $requiredRule,
                'string',
                static function (string $_attribute, mixed $value, \Closure $fail): void {
                    if (\is_string($value) && ! empty($value) && static::searchByName($value, 1)->isEmpty()) {
                        $fail('Il comune selezionato non è valido.');
                    }
                },
            ],
            'cap' => [
                $requiredRule,
                'string',
                static function (string $_attribute, mixed $value, \Closure $fail): void {
                    if (\is_string($value) && ! empty($value) && ! static::isValidCap($value)) {
                        $fail('Il CAP inserito non è valido.');
                    }
                },
            ],
        ];
    }
}
