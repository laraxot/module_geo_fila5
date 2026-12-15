<?php

declare(strict_types=1);

namespace Modules\Geo\Datas;

/**
 * LEGACY, non usare: la posizione in Geo e' `Modules\Geo\Datas\LocationData` (module_quaeris_fila5#146).
 *
 * Nessun codice di produzione importa questa classe, la usano solo i suoi test; la guardia
 * `LegacyLocationDtoNotImportedTest` fa fallire chi la importa. Non porta `@deprecated` perche' i suoi test la
 * istanziano e `phpstan-deprecation-rules` li segnalerebbe. La rimozione e' una decisione aperta: vedi la story
 * Geo 0061.
 */
readonly class LocationDTO
{
    public function __construct(
        public float $latitude,
        public float $longitude,
        public ?string $address = null,
        public ?string $city = null,
        public ?string $country = null,
    ) {}

    /**
     * @return array<string, float|string|null>
     */
    public function toArray(): array
    {
        return [
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
        ];
    }
}
