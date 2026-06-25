<?php

namespace App\Filament\Resources\SolicitudCombustibles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SolicitudCombustibleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('area_solicitante_id')
                    ->required()
                    ->numeric(),
                DatePicker::make('fecha')
                    ->required(),
                TextInput::make('monto')
                    ->required()
                    ->numeric(),
                TextInput::make('unidad_id')
                    ->required()
                    ->numeric(),
                TextInput::make('distancia_km')
                    ->numeric()
                    ->default(null),
                TextInput::make('kilometraje_inicial')
                    ->numeric()
                    ->default(null),
                TextInput::make('kilometraje_final')
                    ->numeric()
                    ->default(null),
                Select::make('solicita_tipo')
                    ->options(['directivo' => 'Directivo', 'chofer' => 'Chofer'])
                    ->required(),
                TextInput::make('solicita_id')
                    ->required()
                    ->numeric(),
                TextInput::make('autoriza_id')
                    ->required()
                    ->numeric(),
                Select::make('recibe_tipo')
                    ->options(['directivo' => 'Directivo', 'chofer' => 'Chofer'])
                    ->required(),
                TextInput::make('recibe_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
