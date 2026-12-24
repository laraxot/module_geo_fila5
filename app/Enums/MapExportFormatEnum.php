<?php

declare(strict_types=1);

namespace Modules\Geo\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

enum MapExportFormatEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case JSON = 'json';
    case CSV = 'csv';
    case GEOJSON = 'geojson';
    case KML = 'kml';
}
