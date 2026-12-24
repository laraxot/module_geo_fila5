<?php

declare(strict_types=1);

namespace Modules\Geo\Datas;

use InvalidArgumentException;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Normalizers\ModelNormalizer;

use function Safe\preg_match;

/**
 * Data Transfer Object per le posizioni geografiche.
 *
 * Unica DTO di posizione del modulo (laraxot/module_quaeris_fila5#146): le
 * copie legacy `Datas/LocationDTO` e `DataTransferObjects/LocationDTO` sono
 * state rimosse, e il contratto di questa classe e' fail-closed perche' un
 * valore che la attraversa non perda ne' inventi campi:
 *
 * - coordinate finite e dentro i range geografici (latitudine [-90, 90],
 *   longitudine [-180, 180]); fuori range o NAN/INF = eccezione subito, con
 *   gli stessi messaggi che le Action di distanza/elevazione gia' si
 *   aspettano, invece di una posizione impossibile che viaggia a valle;
 * - ogni ingresso rifiuta chiavi sconosciute (es. `city`/`country`, i campi
 *   della copia legacy: passarli qui deve fallire nominandoli, non sparire
 *   in silenzio), coordinate mancanti o non numeriche (mai il cast a 0.0,
 *   che sposta il punto nel Golfo di Guinea) e nomi non stringa. Vale anche
 *   per gli ingressi Spatie che non passano da `fromArray()` (stringa JSON,
 *   oggetto, Arrayable, piu' payload): il contratto sta in
 *   `prepareForPipeline()`, che la pipeline di creazione attraversa sempre.
 *   L'ingresso Model e' l'eccezione da chiudere a monte: il ModelNormalizer
 *   di Spatie estrae solo le proprieta' della DTO e perderebbe gli altri
 *   attributi in silenzio, quindi `normalizers()` lo esclude e un modello
 *   passa da Arrayable, con gli extra nominati e rifiutati (quarto giro);
 * - `name`/`address` sono testo serializzabile: UTF-8 valido, niente NUL,
 *   controlli C0/C1 ne' override/isolate bidi (il nome si leggerebbe
 *   rovesciato in admin/PDF); tab e a capo ammessi nell'indirizzo, il nome
 *   resta su una riga sola. Altrimenti a valle `json_encode` fallisce, il
 *   DB tronca in silenzio o un log si spezza in due righe finte.
 */
class LocationData extends Data
{
    /**
     * @param  float  $latitude  Latitudine in gradi decimali
     * @param  float  $longitude  Longitudine in gradi decimali
     * @param  string|null  $name  Nome opzionale della posizione
     * @param  string|null  $address  Indirizzo opzionale della posizione
     */
    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly ?string $name = null,
        public readonly ?string $address = null,
    ) {
        if (! is_finite($this->latitude) || $this->latitude < -90.0 || $this->latitude > 90.0) {
            throw new InvalidArgumentException(sprintf('Latitudine non valida: %F', $this->latitude));
        }
        if (! is_finite($this->longitude) || $this->longitude < -180.0 || $this->longitude > 180.0) {
            throw new InvalidArgumentException(sprintf('Longitudine non valida: %F', $this->longitude));
        }
        foreach (['name' => $this->name, 'address' => $this->address] as $field => $text) {
            if ($text === null) {
                continue;
            }
            // Quinto giro #146: i controlli C1 (U+0080-U+009F) sono UTF-8
            // valido ma controlli come i C0, e override/isolate bidi
            // (U+202A-U+202E, U+2066-U+2069) rovesciano la lettura del
            // nome in admin/PDF. Il nome e' un'etichetta su una riga:
            // CR/LF li' dentro spezzano log e intestazioni a valle,
            // mentre nell'indirizzo l'a-capo resta legittimo.
            $controls = '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/';
            if ($field === 'name') {
                // Tredicesimo giro #146: anche il tab spezza l'etichetta
                // su una riga (colonne di log/CSV), non solo CR/LF.
                $controls = '/[\x00-\x1F\x7F]/';
            }
            // Settimo giro #146: U+2028/U+2029 spezzano la riga come CR/LF
            // (il nome restava su due righe in log e PDF), i caratteri tag
            // U+E0000-U+E007F e il word joiner sono invisibili che
            // distinguono due nomi identici a video, e un testo di soli
            // spazi/invisibili/punteggiatura e' un vuoto travestito da
            // valore (null e' l'assenza dichiarata, non "---").
            // Undicesimo giro #146: il word joiner dichiarato rifiutato
            // al settimo giro non era nella regex. Invisibili di formato
            // (Cf) rifiutati tranne ZWNJ/ZWJ e segni direzionali U+200E/U+200F;
            // variation selector e combining grapheme joiner inclusi.
            $invisible = mb_check_encoding($text, 'UTF-8') && (preg_match('/\p{Cf}/u', str_replace(
                ["\u{200C}", "\u{200D}", "\u{200E}", "\u{200F}"],
                '',
                $text,
            )) === 1
                || preg_match('/[\x{034F}\x{180E}\x{FE00}-\x{FE0F}\x{E0100}-\x{E01EF}]/u', $text) === 1
                // Tredicesimo giro #146: i non assegnati (Cn) non si
                // rendono e distinguono nomi identici a video.
                // Dodicesimo giro #146: filler Hangul/Braille/Khmer,
                // uso privato, noncaratteri e speciali non si rendono
                // (o si rendono come vuoto) e distinguevano nomi
                // identici a video; un segno combinante senza base e
                // ZWJ/ZWNJ/LRM/RLM ai bordi o fra spazi sono un vuoto
                // travestito, fra lettere restano leciti (LRM/RLM ai
                // bordi restano: segni direzionali di nomi veri).
                || preg_match('/[\p{Co}\x{115F}\x{1160}\x{17B4}\x{17B5}\x{180B}-\x{180D}\x{2800}\x{3164}\x{FFA0}\x{FFF0}-\x{FFFC}\x{FDD0}-\x{FDEF}\x{FFFE}\x{FFFF}\x{1FFFE}\x{1FFFF}\x{2FFFE}\x{2FFFF}\x{3FFFE}\x{3FFFF}\x{4FFFE}\x{4FFFF}\x{5FFFE}\x{5FFFF}\x{6FFFE}\x{6FFFF}\x{7FFFE}\x{7FFFF}\x{8FFFE}\x{8FFFF}\x{9FFFE}\x{9FFFF}\x{AFFFE}\x{AFFFF}\x{BFFFE}\x{BFFFF}\x{CFFFE}\x{CFFFF}\x{DFFFE}\x{DFFFF}\x{EFFFE}\x{EFFFF}\x{FFFFE}\x{FFFFF}\x{10FFFE}\x{10FFFF}]/u', $text) === 1
                || preg_match('/\p{Cn}/u', $text) === 1
                // Quattordicesimo giro #146: U+FFFD e' la traccia di una
                // decodifica con perdita (il nome vero e' gia' andato),
                // un segno Mc senza base si rende col cerchio
                // punteggiato, LRM/RLM fra spazi distinguono nomi
                // identici a video (ai bordi e fra lettere restano).
                || preg_match('/\x{FFFD}/u', $text) === 1
                || preg_match('/(?:\A|\s)[\p{Mn}\p{Me}\p{Mc}]/u', $text) === 1
                || preg_match('/\s[\x{200E}\x{200F}]\s/u', $text) === 1
                || preg_match('/\A[\x{200C}\x{200D}]|[\x{200C}\x{200D}]\z|\s[\x{200C}\x{200D}]|[\x{200C}\x{200D}]\s/u', $text) === 1);
            // Quindicesimo giro DV (#146): senza bound un nome da megabyte
            // viaggiava a valle (DB che tronca in silenzio, log/PDF).
            $maxLength = $field === 'name' ? 255 : 1000;
            if (! mb_check_encoding($text, 'UTF-8')
                || mb_strlen($text) > $maxLength
                || $invisible
                || preg_match($controls, $text) === 1
                || preg_match('/[\x{0080}-\x{009F}\x{202A}-\x{202E}\x{2066}-\x{2069}\x{E0000}-\x{E007F}]/u', $text) === 1
                // Quattordicesimo giro #146: U+2028/U+2029 spezzano la
                // riga anche nell'indirizzo (log e intestazioni), dove
                // l'a-capo vero resta legittimo.
                || preg_match('/[\x{2028}\x{2029}]/u', $text) === 1
                || preg_match('/[\p{L}\p{N}]/u', $text) !== 1) {
                throw new InvalidArgumentException('LocationData: testo non serializzabile: '.$field);
            }
        }
    }

    /**
     * Normalizer Spatie senza ModelNormalizer (#146, quarto giro): quel
     * normalizer estrae dal modello solo le proprieta' della DTO, quindi
     * `from($model)` perdeva city/id/timestamp in silenzio aggirando
     * `prepareForPipeline()`. Senza, il modello e' un Arrayable come gli
     * altri e gli attributi extra vengono rifiutati nominandoli; chi vuole
     * costruire la DTO da un modello mappa i quattro campi esplicitamente.
     *
     * @return array<int, mixed>
     */
    public static function normalizers(): array
    {
        $normalizers = config('data.normalizers');

        if (! is_array($normalizers)) {
            return [];
        }

        // Quinto giro #146: la stessa classe in forma variante (slash
        // iniziale, minuscola, sottoclasse o istanza in config) rientrava
        // dal filtro per stringa esatta e from(Model) tornava a perdere
        // attributi in silenzio. Si esclude per identita' di classe.
        return array_values(array_filter(
            $normalizers,
            static function (mixed $normalizer): bool {
                if ($normalizer instanceof ModelNormalizer) {
                    return false;
                }
                if (! is_string($normalizer)) {
                    return true;
                }
                $class = ltrim($normalizer, '\\');

                return strcasecmp($class, ModelNormalizer::class) !== 0
                    && ! is_subclass_of($class, ModelNormalizer::class);
            },
        ));
    }

    /**
     * Converte i dati in un array.
     *
     * @return array{
     *     latitude: float,
     *     longitude: float,
     *     name: ?string,
     *     address: ?string
     * }
     */
    public function toArray(): array
    {
        return [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'name' => $this->name,
            'address' => $this->address,
        ];
    }

    /**
     * Crea una nuova istanza da un array.
     *
     * @param  array<string, mixed>  $data  chiavi ammesse: latitude, longitude, name, address
     */
    public static function fromArray(array $data): self
    {
        self::assertContract($data);

        /** @var array{latitude: float|int|string, longitude: float|int|string, name?: ?string, address?: ?string} $data */
        return new self(
            latitude: (float) $data['latitude'],
            longitude: (float) $data['longitude'],
            name: $data['name'] ?? null,
            address: $data['address'] ?? null,
        );
    }

    /**
     * Lo stesso contratto di `fromArray()` per gli ingressi Spatie che lo
     * aggirano: `from()` con stringa JSON, oggetto, Arrayable o piu' payload
     * normalizza in un array di proprieta' e passa di qui prima della
     * pipeline, quindi chiavi extra e tipi sbagliati falliscono nominati
     * invece di sparire o essere castati in silenzio (#146).
     *
     * @param  array<string, mixed>  $properties
     * @return array<string, mixed>
     */
    public static function prepareForPipeline(array $properties): array
    {
        self::assertContract($properties);

        return $properties;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function assertContract(array $data): void
    {
        $unknown = array_diff(array_keys($data), ['latitude', 'longitude', 'name', 'address']);
        if ($unknown !== []) {
            throw new InvalidArgumentException(
                'LocationData: chiavi non ammesse (campi persi in silenzio vietati): '.implode(', ', $unknown)
            );
        }

        foreach (['latitude', 'longitude'] as $coordinate) {
            if (! array_key_exists($coordinate, $data) || ! is_numeric($data[$coordinate])) {
                throw new InvalidArgumentException('LocationData: coordinata mancante o non numerica: '.$coordinate);
            }
        }

        foreach (['name', 'address'] as $optional) {
            if (array_key_exists($optional, $data) && $data[$optional] !== null && ! is_string($data[$optional])) {
                throw new InvalidArgumentException('LocationData: campo non stringa: '.$optional);
            }
        }
    }
}
