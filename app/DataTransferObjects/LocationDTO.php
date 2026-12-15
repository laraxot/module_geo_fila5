<?php

declare(strict_types=1);

namespace Modules\Geo\DataTransferObjects;

use Modules\Geo\Datas\LocationData;

/**
 * LEGACY, non usare: la posizione in Geo e' `Modules\Geo\Datas\LocationData` (module_quaeris_fila5#146).
 *
 * Converte da e verso `LocationData` e non ha altri chiamanti che il proprio test. La cartella
 * `DataTransferObjects` e' vietata da `DatasFolderConventionTest` (Xot): la classe va rimossa, ma la rimozione
 * aspetta la conferma che nessun consumatore esterno del pacchetto Geo la importi (story Geo 0061). Non porta
 * `@deprecated` perche' il suo test la istanzia e `phpstan-deprecation-rules` lo segnalerebbe. La guardia
 * `LegacyLocationDtoNotImportedTest` fa fallire chi la importa.
 */
readonly class LocationDTO
{
    /**
     * @param  float  $latitude  Latitudine in gradi decimali
     * @param  float  $longitude  Longitudine in gradi decimali
     * @param  string|null  $name  Nome opzionale della posizione
     */
    public function __construct(
        public float $latitude,
        public float $longitude,
        public ?string $name = null,
    ) {}

    /**
     * Crea una nuova istanza da un oggetto LocationData.
     */
    public static function fromLocationData(LocationData $data): self
    {
        return new self(
            latitude: $data->latitude,
            longitude: $data->longitude,
            name: $data->name,
        );
    }

    /**
     * Converte l'oggetto in un'istanza di LocationData.
     */
    public function toLocationData(): LocationData
    {
        return new LocationData(
            latitude: $this->latitude,
            longitude: $this->longitude,
            name: $this->name,
        );
    }
}
