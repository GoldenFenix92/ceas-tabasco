<?php

namespace App\Filament\Resources\Asuntos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AsuntoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('orden')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
