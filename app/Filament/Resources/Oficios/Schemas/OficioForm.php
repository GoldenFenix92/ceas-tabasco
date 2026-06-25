<?php

namespace App\Filament\Resources\Oficios\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OficioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tipo_oficio')
                    ->options([
            'pase_salida' => 'Pase salida',
            'dia_extraordinario' => 'Dia extraordinario',
            'vacaciones' => 'Vacaciones',
        ])
                    ->required(),
                TextInput::make('numero_oficio')
                    ->numeric()
                    ->default(null),
                DatePicker::make('dia_solicitado'),
                DatePicker::make('dia_fin'),
                Toggle::make('es_rango')
                    ->required(),
                TextInput::make('nombres')
                    ->default(null),
                TextInput::make('apellidos')
                    ->default(null),
                TextInput::make('area_adscripcion')
                    ->default(null),
                TextInput::make('dias_totales')
                    ->numeric()
                    ->default(null),
                TextInput::make('horas_solicitadas')
                    ->numeric()
                    ->default(null),
                DatePicker::make('fecha_pase'),
                TextInput::make('mes_solicitud')
                    ->numeric()
                    ->default(null),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
