<?php

declare(strict_types=1);

namespace Modules\Geo\Tests\Fixtures\Traits;

use Modules\Geo\Models\Traits\HasAddress;

final class HasAddressesPhpstanProbe extends GeoPhpstanProbeModel
{
    /** @use HasAddress<self> */
    use HasAddress;
}
