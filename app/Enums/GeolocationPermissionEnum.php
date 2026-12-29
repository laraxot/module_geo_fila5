<?php

declare(strict_types=1);

namespace Modules\Geo\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato del permesso di geolocalizzazione nel browser (Permissions API: granted, prompt, denied), piu' `unknown` dove
 * il browser non lo espone. Etichetta, colore e icona: `lang/{locale}/geolocation_permission_enum.php`.
 *
 * @see ../../docs/contracts/operazioni-generali.md
 * @see https://developer.mozilla.org/en-US/docs/Web/API/PermissionStatus/state
 */
enum GeolocationPermissionEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case GRANTED = 'granted';
    case PROMPT = 'prompt';
    case DENIED = 'denied';
    case UNKNOWN = 'unknown';
}
