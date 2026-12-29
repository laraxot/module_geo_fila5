<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\LocationResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class LocationInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'main' => Section::make('main')->schema([
                'name' => TextEntry::make('name'),
                'description' => TextEntry::make('description')->placeholder('—'),
            ])->columns(2)->columnSpanFull(),
            'address' => Section::make('address')->schema([
                'street' => TextEntry::make('street')->placeholder('—'),
                'city' => TextEntry::make('city')->placeholder('—'),
                'state' => TextEntry::make('state')->placeholder('—'),
                'zip' => TextEntry::make('zip')->placeholder('—'),
                'formatted_address' => TextEntry::make('formatted_address')->placeholder('—')->columnSpanFull(),
            ])->columns(2)->columnSpanFull(),
            'position' => Section::make('position')->schema([
                'lat' => TextEntry::make('lat'),
                'lng' => TextEntry::make('lng'),
                'processed' => IconEntry::make('processed')->boolean(),
            ])->columns(3)->columnSpanFull(),
        ];
    }
}
