<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\AddressResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\Geo\Enums\AddressTypeEnum;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class AddressesTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable(),
            'route' => TextColumn::make('route'),
            'locality' => TextColumn::make('locality')->searchable(),
            'comune' => TextColumn::make('administrative_area_level_3'),
            'provincia' => TextColumn::make('administrative_area_level_2'),
            'postal_code' => TextColumn::make('postal_code'),
            'type' => TextColumn::make('type')->badge(),
            'is_primary' => TextColumn::make('is_primary')
                ->badge()
                ->formatStateUsing(static fn (bool $state): string => __('filament-forms::components.select.boolean.'.($state ? 'true' : 'false'))),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('geo::addresses.table.empty_heading'))
            ->emptyStateDescription(__('geo::addresses.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'type' => SelectFilter::make('type')
                ->label(__('geo::addresses.filters.type.label'))
                ->options(AddressTypeEnum::class)
                ->multiple(),
            'is_primary' => TernaryFilter::make('is_primary')
                ->label(__('geo::addresses.filters.is_primary.label')),
        ];
    }
}
