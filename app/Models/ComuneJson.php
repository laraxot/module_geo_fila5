<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Geo\Rules\ComuneIstatCode;

use function Safe\preg_match;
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
     * Codice argomento con larghezza del campo (D157, #146): «5» e'
     * la regione 05 e «1100» il CAP 01100, come gia' il numero JSON
     * nel catalogo (D141); cercarlo senza zero restituiva vuoto.
     */
    private static function canonicalCodeWidth(string $code, int $width): string
    {
        return self::normalizeNumericCode(self::canonicalCode($code), $width);
    }

    /**
     * D173 (#146): codice stringa decimale da CSV («5.0», «28,0»,
     * CAP «1100.0») e zeri extra («005», «001100») sono lo stesso
     * codice del numero JSON di D157, da catalogo e da argomento:
     * senza, la riga o la ricerca cadevano a vuoto. Decimale non
     * intero («5.5») non e' un codice e resta fuori.
     */
    private static function normalizeNumericCode(string $code, int $width): string
    {
        if (preg_match('/\A\+?(\d+)(?:[.,]0+)?\z/', $code, $matches) !== 1) {
            return $code;
        }
        $digits = ltrim($matches[1] ?? '', '0');
        $digits = $digits === '' ? '0' : $digits;

        return $width > 0 ? str_pad($digits, $width, '0', STR_PAD_LEFT) : $digits;
    }

    /**
     * Codice letto dal catalogo in forma canonica (D125, #146):
     * D109 ha canonizzato argomento e gerarchia annidata, non il
     * lato catalogo di ComuneJson, quindi un codice regione/
     * provincia/CAP fullwidth o con bordi NBSP nel catalogo non
     * incontrava mai l'argomento canonico e le due gerarchie
     * divergevano sullo stesso catalogo.
     */
    private static function catalogCode(mixed $code, int $width = 0): string
    {
        // D141 (#146): un codice catalogo come numero JSON (regione
        // 5, provincia 28, CAP 35100, comune 98001) e' lo stesso
        // codice: il numero non porta lo zero iniziale, lo rimette
        // la larghezza del campo. Prima cadeva a vuoto e la riga
        // spariva da ogni gerarchia.
        // D157 (#146): anche il numero decimale JSON (5.0, 27042.0)
        // e la stringa senza zero iniziale («5», «98001», CAP
        // «1100») sono lo stesso codice; negativo o non intero non
        // e' un codice e resta fuori.
        if (\is_float($code)) {
            if (! is_finite($code) || $code < 0 || floor($code) !== $code) {
                return '';
            }
            $code = (int) $code;
        }
        if (\is_int($code)) {
            if ($code < 0) {
                return '';
            }
            $code = (string) $code;
            if ($width > 0) {
                $code = str_pad($code, $width, '0', STR_PAD_LEFT);
            }

            return $code;
        }
        if (! \is_string($code)) {
            return '';
        }

        return self::normalizeNumericCode(self::canonicalCode($code), $width);
    }

    /**
     * Nome catalogo ripulito (D141, #146): bordi Unicode e invisibili
     * non sono parte del nome; un nome di soli invisibili e' nessun
     * nome e il codice resta fuori mappa, la validazione non passa
     * per una regione senza nome.
     */
    private static function catalogName(mixed $name): string
    {
        if (! \is_string($name) || ! mb_check_encoding($name, 'UTF-8')) {
            return '';
        }
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($name, \Normalizer::FORM_KC);
            $name = is_string($normalized) ? $normalized : $name;
        }
        $name = preg_replace('/\p{Cf}+/u', '', $name);
        $name = preg_replace('/[\p{Z}\s]+/u', ' ', $name);

        return trim($name);
    }

    /**
     * Codice catastale canonico (D141, #146): fullwidth e minuscolo
     * sono lo stesso codice (G224), come gia' i codici numerici.
     */
    private static function catalogCatastale(mixed $code): ?string
    {
        $name = self::catalogName($code);

        return $name === '' ? null : mb_strtoupper(str_replace(' ', '', $name));
    }

    /**
     * Mappa codice canonico => nome dai cataloghi annidati: codice
     * vuoto escluso, stesso codice con nomi diversi ambiguo alla
     * sorgente ed escluso, mai l'ultimo in silenzio (D125, #146).
     *
     * @template T
     *
     * @param  Collection<int, T>  $rows
     * @return Collection<string, string>
     */
    private static function codeNameMap(Collection $rows, string $group): Collection
    {
        $map = [];
        $conflicts = [];
        foreach ($rows as $row) {
            $nested = \is_array($row) ? ($row[$group] ?? null) : null;
            if (! \is_array($nested)) {
                continue;
            }
            $code = self::catalogCode($nested['codice'] ?? null, $group === 'regione' ? 2 : 3);
            $name = self::catalogName($nested['nome'] ?? null);
            if ($code === '' || $name === '' || isset($conflicts[$code])) {
                continue;
            }
            // D141 (#146): nome equivalente (bordi, invisibili,
            // maiuscole, accenti) non e' un conflitto: lo stesso
            // codice con «Veneto» e « veneto » restava fuori mappa
            // come ambiguo. Conflitto solo a nome canonico diverso.
            if (isset($map[$code])) {
                if (self::canonicalName($map[$code]) !== self::canonicalName($name)) {
                    unset($map[$code]);
                    $conflicts[$code] = true;
                }

                continue;
            }
            $map[$code] = $name;
        }

        /** @var Collection<string, string> $result */
        $result = (new Collection($map))->sort();

        return $result;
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
        // D125 (#146): apostrofo e spazio sono lo stesso nome, come
        // gia' il trattino: «sant angelo» non trovava Sant'Angelo.
        $name = strtr($name, ["\u{2019}" => ' ', "\u{2018}" => ' ', '`' => ' ', "\u{00B4}" => ' ', "'" => ' ']);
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
        $regionCode = self::canonicalCodeWidth($regionCode, 2);
        $cacheKey = self::cacheKey("region_{$regionCode}");
        if ($regionCode === '') {
            return new Collection;
        }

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
                ->filter(static fn (array $item): bool => self::catalogCode($item['regione']['codice'], 2) === $regionCode)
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
        $provinceCode = self::canonicalCodeWidth($provinceCode, 3);
        $cacheKey = self::cacheKey("province_{$provinceCode}");
        if ($provinceCode === '') {
            return new Collection;
        }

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
                ->filter(static fn (array $item): bool => self::catalogCode($item['provincia']['codice'], 3) === $provinceCode)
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
        $cap = self::canonicalCodeWidth($cap, 5);
        if ($cap === '') {
            return new Collection;
        }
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

        return array_values(array_filter(array_map(
            static fn (mixed $cap): string => self::catalogCode($cap, 5),
            $capList,
        ), static fn (string $cap): bool => $cap !== ''));
    }

    /**
     * Get all regions with their codes and names.
     *
     * @return Collection<string, string> [code => name]
     */
    public static function allRegions(): Collection
    {
        /** @var Collection<string, string> $result */
        $result = Cache::remember(self::cacheKey('all_regions'), self::CACHE_TTL, fn () => self::codeNameMap(static::all(), 'regione'));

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
        $result = Cache::remember(self::cacheKey('all_provinces'), self::CACHE_TTL, fn () => self::codeNameMap(static::all(), 'provincia'));

        return $result;
    }

    /**
     * Get all provinces for a specific region.
     *
     * @return Collection<string, string> [code => name]
     */
    public static function getProvincesByRegion(string $regionCode): Collection
    {
        $regionCode = self::canonicalCodeWidth($regionCode, 2);
        $cacheKey = self::cacheKey("region_{$regionCode}_provinces");

        if ($regionCode === '') {
            return new Collection;
        }
        /** @var Collection<string, string> $result */
        $result = Cache::remember($cacheKey, self::CACHE_TTL, fn () => self::codeNameMap(
            static::all()->filter(static fn (array $item): bool => self::catalogCode($item['regione']['codice'], 2) === $regionCode),
            'provincia',
        ));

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
        // D125 (#146): nome canonico vuoto non matcha la riga
        // malformata senza nome, come la ricerca vuota di D109.
        if ($canonicalCity === '') {
            return new Collection;
        }
        $matches = static::all()
            ->filter(static fn (array $item): bool => self::canonicalName(self::getComuneName($item)) === $canonicalCity)
            ->values();
        // D157 (#146): nome presente in due comuni diversi (Castro
        // in due province): i CAP non si fondono in un elenco che
        // sembra di un solo comune, come la gerarchia ambigua D141.
        $codes = $matches
            ->map(static fn (array $item): string => self::catalogCode($item['codice'], 6))
            ->unique()
            ->values();
        if ($codes->count() > 1) {
            return new Collection;
        }
        // D173 (#146): stesso codice ma due gerarchie (Doppia in due
        // regioni): anche i CAP non si fondono in un elenco che
        // sembra di un solo comune, come la gerarchia di D157.
        $hierarchies = $matches
            ->map(static fn (array $item): string => implode('|', [
                self::catalogCode($item['regione']['codice'], 2),
                self::canonicalName(self::catalogName($item['regione']['nome'])),
                self::catalogCode($item['provincia']['codice'], 3),
                self::canonicalName(self::catalogName($item['provincia']['nome'])),
            ]))
            ->unique()
            ->values();
        if ($hierarchies->count() > 1) {
            return new Collection;
        }
        /** @var Collection<int, string> $result */
        $result = $matches
            ->flatMap(static fn (array $item): array => self::getCapList($item))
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
        $cap = self::canonicalCodeWidth($cap, 5);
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
            // D141 (#146): gerarchia solo per nome esatto canonico.
            // La ricerca parziale faceva ereditare a «Pad» la
            // gerarchia di Padova, e un nome presente in due
            // province (Castro) sceglieva la prima in silenzio:
            // ambiguo alla sorgente, nessuna gerarchia.
            if ($comuneNome === '') {
                return;
            }
            $matches = static::all()
                ->filter(static fn (array $item): bool => self::canonicalName(self::getComuneName($item)) === $comuneNome)
                ->values();
            $codes = $matches
                ->map(static fn (array $item): string => self::catalogCode($item['codice'], 6))
                ->unique()
                ->values();
            // D157 (#146): stesso codice comune ma due gerarchie
            // (regione/provincia diverse) e' ambiguo alla sorgente
            // come due codici: nessuna gerarchia scelta in silenzio.
            $hierarchies = $matches
                ->map(static fn (array $item): string => implode('|', [
                    self::catalogCode($item['regione']['codice'], 2),
                    self::canonicalName(self::catalogName($item['regione']['nome'])),
                    self::catalogCode($item['provincia']['codice'], 3),
                    self::canonicalName(self::catalogName($item['provincia']['nome'])),
                ]))
                ->unique()
                ->values();
            // D173 (#146): stesso comune con catastale o popolazione
            // diversi e' ambiguo alla sorgente come due gerarchie:
            // nessuna prima riga scelta in silenzio.
            $identities = $matches
                ->map(static fn (array $item): string => implode('|', [
                    self::catalogCatastale($item['codiceCatastale']) ?? '',
                    (string) ($item['popolazione'] ?? ''),
                ]))
                ->unique()
                ->values();
            if ($matches->isEmpty() || $codes->count() > 1 || $hierarchies->count() > 1 || $identities->count() > 1) {
                return;
            }
            /** @var array{
             *     nome: string,
             *     codice: string,
             *     regione: array{codice: string, nome: string},
             *     provincia: array{codice: string, nome: string},
             *     cap: array<int, string>,
             *     codiceCatastale: string,
             *     popolazione: int
             * } $comune */
            $comune = $matches->first();

            return [
                'regione' => ['codice' => self::catalogCode($comune['regione']['codice'], 2), 'nome' => self::catalogName($comune['regione']['nome'])],
                'provincia' => ['codice' => self::catalogCode($comune['provincia']['codice'], 3), 'nome' => self::catalogName($comune['provincia']['nome'])],
                'comune' => [
                    'nome' => $comune['nome'],
                    'codice' => self::catalogCode($comune['codice'], 6),
                    'codiceCatastale' => self::catalogCatastale($comune['codiceCatastale']),
                    'popolazione' => $comune['popolazione'],
                ],
                // Righe duplicate coerenti dello stesso comune: i
                // CAP si uniscono, non solo quelli della prima riga.
                'cap' => $matches
                    ->flatMap(static fn (array $item): array => self::getCapList($item))
                    ->unique()
                    ->sort()
                    ->values()
                    ->all(),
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
                    if (\is_string($value) && ! static::allRegions()->has(self::canonicalCodeWidth($value, 2))) {
                        $fail('La regione selezionata non è valida.');
                    }
                },
            ],
            'provincia_codice' => [
                $requiredRule,
                'string',
                static function (string $_attribute, mixed $value, \Closure $fail): void {
                    if (\is_string($value) && ! static::allProvinces()->has(self::canonicalCodeWidth($value, 3))) {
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
