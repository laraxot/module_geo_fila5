<?php

declare(strict_types=1);

namespace Modules\Geo\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Fase della richiesta di posizione in cui e' arrivato l'esito: prima risposta veloce, richiesta precisa, affinamento.
 * I valori sono quelli scritti nel log `geo.location_report`. Etichetta, colore e icona: `lang/{locale}/geolocation_stage_enum.php`.
 *
 * @see ../../docs/contracts/operazioni-generali.md
 * @see ../../docs/adr/0006-mobile-geolocation-strategy.md
 */
enum GeolocationStageEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case FAST = 'fast';
    case PRECISE = 'precise';
    case REFINE = 'refine';
}
