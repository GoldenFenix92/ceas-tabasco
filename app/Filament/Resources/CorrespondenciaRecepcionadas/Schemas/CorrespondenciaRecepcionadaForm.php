<?php

namespace App\Filament\Resources\CorrespondenciaRecepcionadas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CorrespondenciaRecepcionadaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('folio')
                    ->required(),
                DatePicker::make('fecha')
                    ->required(),
                TextInput::make('tipo')
                    ->default(null),
                TextInput::make('remitente_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('destinatario_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('asunto_id')
                    ->numeric()
                    ->default(null),
                Textarea::make('asunto_texto')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('comentario')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
