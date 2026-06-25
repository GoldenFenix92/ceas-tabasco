<?php

namespace App\Filament\Resources\Chofers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ChoferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombres')
                    ->required(),
                TextInput::make('apellidos')
                    ->required(),
                TextInput::make('cargo')
                    ->required(),
                TextInput::make('unidad')
                    ->default(null),
            ]);
    }
}
