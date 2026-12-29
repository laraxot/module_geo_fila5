<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\LocationResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class LocationForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'main' => Section::make('main')
                ->schema([
                    TextInput::make('name')->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('lat')->required()->numeric()->minValue(-90)->maxValue(90),
                    TextInput::make('lng')->required()->numeric()->minValue(-180)->maxValue(180),
                ])
                ->columns(2),
            'address' => Section::make('address')
                ->schema([
                    TextInput::make('street')->maxLength(255),
                    TextInput::make('city')->maxLength(255),
                    TextInput::make('state')->maxLength(255),
                    TextInput::make('zip')->maxLength(255),
                    TextInput::make('formatted_address')->maxLength(1024)->columnSpanFull(),
                ])
                ->columns(2),
        ];
    }
}
