<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\AddressResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Geo\Actions\Address\GetAreaNameAction;
use Modules\Geo\Enums\AddressTypeEnum;
use Modules\Geo\Models\Locality;
use Modules\Geo\Models\Province;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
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
            'locality' => TextColumn::make('locality')
                ->formatStateUsing(static fn (mixed $state): ?string => app(GetAreaNameAction::class)->execute('locality', $state))
                ->searchable(query: static fn (Builder $query, string $search): Builder => self::searchArea($query, 'locality', $search, new Locality)),
            'comune' => TextColumn::make('administrative_area_level_3'),
            'provincia' => TextColumn::make('administrative_area_level_2')
                ->formatStateUsing(static fn (mixed $state): ?string => app(GetAreaNameAction::class)->execute('administrative_area_level_2', $state))
                ->searchable(query: static fn (Builder $query, string $search): Builder => self::searchArea($query, 'administrative_area_level_2', $search, new Province)),
            'postal_code' => TextColumn::make('postal_code'),
            'type' => TextColumn::make('type')->badge(),
            'is_primary' => TextColumn::make('is_primary')
                ->badge()
                ->formatStateUsing(static fn (bool $state): string => __('filament-forms::components.select.boolean.'.($state ? 'true' : 'false'))),
        ];
    }

    /**
     * Nel database puo' esserci il codice ISTAT: si cerca anche per nome del comune o della provincia.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    private static function searchArea(Builder $query, string $column, string $search, Locality|Province $area): Builder
    {
        return $query
            ->where($column, 'like', "%{$search}%")
            ->orWhereIn($column, $area->newQuery()
                ->where('name', 'like', "%{$search}%")
                ->pluck('id')
                ->map(SafeStringCastAction::cast(...))
                ->all());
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
