<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\AddressResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Geo\Actions\Address\GetAreaNameAction;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class AddressInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'main' => Section::make('main')->schema([
                'name' => TextEntry::make('name')->placeholder('—'),
                'type' => TextEntry::make('type')->badge()->placeholder('—'),
                'is_primary' => IconEntry::make('is_primary')->boolean(),
                'description' => TextEntry::make('description')->placeholder('—')->columnSpanFull(),
            ])->columns(3)->columnSpanFull(),
            'address' => Section::make('address')->schema([
                'route' => TextEntry::make('route')->placeholder('—'),
                'street_number' => TextEntry::make('street_number')->placeholder('—'),
                'locality' => TextEntry::make('locality')
                    ->formatStateUsing(static fn (mixed $state): ?string => app(GetAreaNameAction::class)->execute('locality', $state))->placeholder('—'),
                'postal_code' => TextEntry::make('postal_code')->placeholder('—'),
                'comune' => TextEntry::make('administrative_area_level_3')->placeholder('—'),
                'provincia' => TextEntry::make('administrative_area_level_2')
                    ->formatStateUsing(static fn (mixed $state): ?string => app(GetAreaNameAction::class)->execute('administrative_area_level_2', $state))->placeholder('—'),
                'regione' => TextEntry::make('administrative_area_level_1')
                    ->formatStateUsing(static fn (mixed $state): ?string => app(GetAreaNameAction::class)->execute('administrative_area_level_1', $state))->placeholder('—'),
                'country' => TextEntry::make('country')->placeholder('—'),
            ])->columns(2)->columnSpanFull(),
            'position' => Section::make('position')->schema([
                'latitude' => TextEntry::make('latitude')->placeholder('—'),
                'longitude' => TextEntry::make('longitude')->placeholder('—'),
            ])->columns(2)->columnSpanFull(),
        ];
    }
}
