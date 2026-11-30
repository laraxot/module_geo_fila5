<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\LocationResource\Pages;

use Modules\Geo\Filament\Resources\LocationResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

<<<<<<< HEAD
class ListLocations extends XotBaseListRecords
{
    protected static string $resource = LocationResource::class;

    protected static ?string $title = 'All Locations';

    protected function getHeaderWidgets(): array
    {
        return [
            //            LocationResource\Widgets\LocationMapWidget::class,
        ];
    }

    //    protected function getTableFiltersFormWidth(): string
    //    {
    //        return '4xl';
    //    }
=======
/**
 * Elenco località: titolo da Lang (`geo::location`), niente stringa hardcoded.
 *
 * @see Modules/Geo/docs/manuals/manuale-utente.md
 */
class ListLocations extends XotBaseListRecords
{
    protected static string $resource = LocationResource::class;
>>>>>>> laraxot/dev
}
