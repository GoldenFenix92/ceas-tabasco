<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('categoria')
                    ->default(null),
                Textarea::make('funciones')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('trash_retention_days')
                    ->required()
                    ->numeric()
                    ->default(7),
                TextInput::make('storage_limit_mb')
                    ->required()
                    ->numeric()
                    ->default(51200),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Toggle::make('enabled')
                    ->required(),
                TextInput::make('role_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('role_level')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('profile_photo_path')
                    ->default(null),
            ]);
    }
}
