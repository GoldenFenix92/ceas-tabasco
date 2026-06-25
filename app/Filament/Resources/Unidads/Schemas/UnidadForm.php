<?php

namespace App\Filament\Resources\Unidads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UnidadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('inventario')
                    ->required(),
                TextInput::make('placa')
                    ->default(null),
                TextInput::make('marca')
                    ->required(),
                TextInput::make('modelo')
                    ->required(),
                TextInput::make('serie')
                    ->default(null),
                TextInput::make('chofer_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
