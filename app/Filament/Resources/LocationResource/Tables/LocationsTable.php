<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\LocationResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class LocationsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'city' => TextColumn::make('city')->searchable()->sortable(),
            'formatted_address' => TextColumn::make('formatted_address')->limit(60),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'id' => IDColumn::make('id')->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('geo::locations.table.empty_heading'))
            ->emptyStateDescription(__('geo::locations.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
