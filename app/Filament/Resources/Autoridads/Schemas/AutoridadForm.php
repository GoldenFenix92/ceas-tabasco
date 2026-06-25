<?php

namespace App\Filament\Resources\Autoridads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AutoridadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre_completo')
                    ->required(),
                TextInput::make('cargo')
                    ->required(),
            ]);
    }
}
