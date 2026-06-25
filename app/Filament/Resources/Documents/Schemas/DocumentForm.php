<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('file_path')
                    ->required(),
                TextInput::make('mime_type')
                    ->default(null),
                TextInput::make('size')
                    ->numeric()
                    ->default(null),
                TextInput::make('folder_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
