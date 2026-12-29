<?php

declare(strict_types=1);

namespace Modules\Geo\Actions\Address;

use Modules\Geo\Models\Locality;
use Modules\Geo\Models\Province;
use Modules\Geo\Models\Region;
use Spatie\QueueableAction\QueueableAction;

/**
 * Nome del comune, della provincia o della regione da mostrare: il form degli indirizzi salva i codici ISTAT, le ricerche
 * su mappa il nome. Un codice sconosciuto torna com'e'.
 */
class GetAreaNameAction
{
    use QueueableAction;

    /**
     * @param  'locality'|'administrative_area_level_2'|'administrative_area_level_1'  $attribute
     */
    public function execute(string $attribute, mixed $value): ?string
    {
        if (! is_string($value) || $value === '' || $value === '0') {
            return null;
        }
        if (! ctype_digit($value)) {
            return $value;
        }

        $area = match ($attribute) {
            'locality' => Locality::query()->find((int) $value),
            'administrative_area_level_2' => Province::query()->find((int) $value),
            'administrative_area_level_1' => Region::query()->find((int) $value),
        };
        $name = $area?->getAttribute('name');

        return is_string($name) && $name !== '' ? $name : $value;
    }
}
