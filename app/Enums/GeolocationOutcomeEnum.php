<?php

declare(strict_types=1);

namespace Modules\Geo\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Esito di una richiesta di posizione dal browser, come lo riporta la pagina: posizione precisa, approssimata o errore.
 * I valori sono quelli scritti nel log `geo.location_report`. Etichetta, colore e icona: `lang/{locale}/geolocation_outcome_enum.php`.
 *
 * @see ../../docs/contracts/operazioni-generali.md
 * @see ../../../Xot/docs/adr/0053-const-solo-come-ultima-spiaggia.md
 */
enum GeolocationOutcomeEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case PRECISE = 'precise';
    case APPROXIMATE = 'approximate';
    case ERROR = 'error';
}
