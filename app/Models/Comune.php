<?php

declare(strict_types=1);

namespace Modules\Geo\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Modules\Geo\Actions\GeoData\GetItalianMunicipalitiesPathAction;
use Modules\Geo\Database\Factories\ComuneFactory;
use Modules\Geo\Rules\ComuneIstatCode;
use Modules\Tenant\Models\Traits\SushiToJson;
use Modules\Xot\Contracts\ProfileContract;
use Webmozart\Assert\Assert;

use function Safe\preg_match;
use function Safe\preg_split;

/**
 * Modello per i comuni italiani con Sushi.
 *
 * Catalogo default: `comuni-istat.json` (chiavi camelCase / sigla). In `getRows()`
 * le chiavi vengono normalizzate a snake_case allineato a `$fillable` / `$schema`
 * (module_quaeris_fila5#139).
 *
 * @property string|null $nome
 * @property string|null $codice
 * @property array<array-key, mixed>|null $zona
 * @property array<array-key, mixed>|null $regione
 * @property array<array-key, mixed>|null $provincia
 * @property string|null $sigla_provincia
 * @property string|null $codice_catastale
 * @property array<array-key, mixed>|null $cap
 * @property int|null $popolazione
 * @property int|null $id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $updater
 * @property ProfileContract|null $deleter
 *
 * @method static Builder<static>|Comune newModelQuery()
 * @method static Builder<static>|Comune newQuery()
 * @method static Builder<static>|Comune query()
 * @method static ComuneFactory factory($count = null, $state = [])
 *
 * @property string|null $sigla
 * @property string|null $codiceCatastale
 * @property int|null $popolazione
 *
 * @mixin \Eloquent
 */
class Comune extends BaseModel
{
    use SushiToJson;

    public string $jsonDirectory = '';

    /** @var array<int, string> */
    public $translatable = [];

    /**
     * Campi del catalogo normalizzato. Coordinate/altimetria solo se presenti nel JSON
     * legacy; sul file ISTAT restano null.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'codice',
        'nome',
        'zona',
        'regione',
        'provincia',
        'sigla',
        'codiceCatastale',
        'cap',
        'popolazione',
    ];

    /**
     * Schema Sushi esplicito per ogni colonna usata dopo normalizzazione (#139).
     *
     * @var array<string, string>
     */
    protected array $schema = [
        'id' => 'integer',
        'codice' => 'string',
        'nome' => 'string',
        'zona' => 'json',
        'provincia' => 'json',
        'regione' => 'json',
        'cap' => 'json',
        'sigla_provincia' => 'string',
        'codice_catastale' => 'string',
        'popolazione' => 'integer',
        'zona_altimetrica' => 'string',
        'altitudine' => 'integer',
        'superficie' => 'float',
        'lat' => 'float',
        'lng' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    public function getJsonFile(): string
    {
        // Unico resolver del catalogo (#146): override `geo.config.comuni_json_path`
        // e default ISTAT vivono in GetItalianMunicipalitiesPathAction.
        return app(GetItalianMunicipalitiesPathAction::class)->execute();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getRows(): array
    {
        $rows = $this->getSushiRows();
        $normalized = [];

        foreach ($rows as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $normalized[] = self::normalizeCatalogRow($row, $index);
        }

        return $normalized;
    }

    /**
     * @param  array<array-key, mixed>  $row
     * @return array<string, mixed>
     */
    private static function normalizeCatalogRow(array $row, int $index): array
    {
        if (! array_key_exists('codice_catastale', $row) && array_key_exists('codiceCatastale', $row)) {
            $row['codice_catastale'] = $row['codiceCatastale'];
        }

        if (! array_key_exists('sigla_provincia', $row) && array_key_exists('sigla', $row)) {
            $row['sigla_provincia'] = $row['sigla'];
        }

        if (! array_key_exists('id', $row) || $row['id'] === null || $row['id'] === '') {
            $codice = $row['codice'] ?? null;
            if (is_numeric($codice)) {
                $row['id'] = (int) $codice;
            } else {
                $row['id'] = $index + 1;
            }
        }

        // Il codice ISTAT resta una stringa: Sushi perderebbe lo zero iniziale in 7.534 comuni
        // su 7.904. `$row` arriva da un JSON esterno, quindi il valore e' `mixed` e si restringe
        // prima di convertirlo: un oggetto o un array qui sarebbe un catalogo malformato, e
        // `(string)` su quelli lancerebbe invece di dirlo.
        $codiceGrezzo = $row['codice'] ?? null;
        if ($codiceGrezzo !== null && ! is_string($codiceGrezzo)) {
            Assert::scalar($codiceGrezzo, 'Il catalogo dei comuni ha un `codice` non scalare.');
            $row['codice'] = (string) $codiceGrezzo;
        }

        $out = [];
        foreach ($row as $key => $value) {
            if (is_string($key)) {
                $out[$key] = $value;
            }
        }

        return $out;
    }

    /**
     * Le regioni come oggetti `{codice, nome}`: il `codice` e' l'argomento di
     * `getProvinceByRegione()`.
     *
     * @return Collection<int, array<array-key, mixed>>
     */
    public static function getRegioni(): Collection
    {
        $regioni = [];

        foreach (static::all() as $comune) {
            $regione = $comune->regione;
            if (! is_array($regione)) {
                continue;
            }

            $regioni[] = $regione;
        }

        /** @var Collection<int, array<array-key, mixed>> $result */
        $result = collect($regioni)
            ->unique()
            ->sort()
            ->values();

        return $result;
    }

    /**
     * Le province di una regione, per codice ISTAT della regione (`"05"`).
     *
     * Nel catalogo `regione` e' un oggetto `{codice, nome}`: si confronta il codice con il
     * percorso JSON, come fa `LocationSelector`. Prima si confrontava la colonna con una
     * stringa e non si trovava niente (module_quaeris_fila5#140).
     *
     * @return Collection<int, array<array-key, mixed>>
     */
    public static function getProvinceByRegione(string $codiceRegione): Collection
    {
        $province = [];

        foreach (static::where('regione->codice', $codiceRegione)->get() as $comune) {
            $provincia = $comune->provincia;
            if (! is_array($provincia)) {
                continue;
            }

            $province[] = $provincia;
        }

        /** @var Collection<int, array<array-key, mixed>> $result */
        $result = collect($province)
            ->unique()
            ->sort()
            ->values();

        return $result;
    }

    /**
     * I comuni di una provincia, per codice ISTAT della provincia (`"028"`).
     *
     * @return Collection<int, static>
     */
    public static function getComuniByProvincia(string $codiceProvincia): Collection
    {
        /** @var Collection<int, static> $comuni */
        $comuni = static::where('provincia->codice', $codiceProvincia)->orderBy('nome')->get();

        return $comuni;
    }

    public static function findByNome(string $nome): ?static
    {
        /** @var static|null $comune */
        $comune = static::all()
            ->first(fn (self $item): bool => strtolower($item->nome ?? '') === strtolower($nome));

        return $comune;
    }

    /**
     * @return Collection<int, Comune>
     */
    public static function findByCap(string $cap): Collection
    {
        // Confronto esatto sul singolo CAP (module_quaeris_fila5#144, quarto
        // giro): il LIKE precedente trovava comuni per frammento ('0091'),
        // per wildcard ('%') e a cavallo fra CAP concatenati, cioe' la
        // stessa assegnazione a caso che GetComuneByCapAction vieta.
        // Quindicesimo giro (#138): CAP fullwidth/NBSP in ingresso,
        // stessa canonizzazione dell'Action e del catalogo.
        $cap = ComuneIstatCode::canonicalDigits($cap);
        if (preg_match('/\A\d{5}\z/', $cap) !== 1) {
            return collect();
        }

        /** @var list<Comune> $found */
        $found = [];
        foreach (static::all() as $comune) {
            $matches = (static function (self $comune) use ($cap): bool {
                $rawCaps = $comune->cap;
                if (is_string($rawCaps)) {
                    $rawCaps = [$rawCaps];
                }
                if (! is_array($rawCaps)) {
                    return false;
                }
                foreach ($rawCaps as $value) {
                    if (! is_string($value) && ! is_int($value)) {
                        continue;
                    }
                    // Tredicesimo giro (#138): stessa regola di
                    // GetComuneByCapAction, piu' CAP in un solo elemento
                    // separati da spazio o slash (`20998 20999/20997`)
                    // non si trovavano, e i frammenti di «2 0094» non
                    // sono due CAP.
                    /** @var list<string> $tokens */
                    // Quindicesimo giro (#138): separatori underscore/
                    // punto/colon/bullet/trattino lungo, stessa regola.
                    // Quattordicesimo giro (#138): stessa regola di
                    // GetComuneByCapAction, trattino/NBSP/fullwidth.
                    $tokens = array_values(array_filter(
                        preg_split('/[,;|\s\/\-_.:\x{2022}\x{2013}\x{2014}]+/u', trim(ComuneIstatCode::canonicalDigits((string) $value))) ?: [],
                        static fn (mixed $token): bool => \is_string($token) && $token !== '',
                    ));
                    foreach ($tokens as $candidate) {
                        if (preg_match('/\A\d{1,5}\z/', $candidate) === 1
                            && (\count($tokens) === 1 || \strlen($candidate) === 5)
                            && str_pad($candidate, 5, '0', STR_PAD_LEFT) === $cap) {
                            return true;
                        }
                    }
                }

                return false;
            })($comune);
            if ($matches) {
                $found[] = $comune;
            }
        }

        return collect($found);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findComune(int $id): ?array
    {
        $comune = static::query()->where('id', $id)->first();

        if (! $comune instanceof self) {
            return null;
        }

        /** @var array<string, mixed> $data */
        $data = [];
        foreach ($comune->toArray() as $key => $value) {
            if (! is_string($key)) {
                continue;
            }

            $data[$key] = $value;
        }

        return $data;
    }

    public function getJsonDirectory(): string
    {
        return $this->jsonDirectory;
    }

    public function setJsonDirectory(string $directory): void
    {
        $this->jsonDirectory = $directory;
    }

    /** @return array<string, string> */
    #[\Override]
    protected function casts(): array
    {
        return [
            'regione' => 'array',
            'zona' => 'array',
            'provincia' => 'array',
            'cap' => 'array',
        ];
    }
}
