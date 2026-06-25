<?php

namespace App\Filament\Resources\Destinatarios;

use App\Filament\Resources\Destinatarios\Pages\CreateDestinatario;
use App\Filament\Resources\Destinatarios\Pages\EditDestinatario;
use App\Filament\Resources\Destinatarios\Pages\ListDestinatarios;
use App\Filament\Resources\Destinatarios\Schemas\DestinatarioForm;
use App\Filament\Resources\Destinatarios\Tables\DestinatariosTable;
use App\Models\Destinatario;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DestinatarioResource extends Resource
{
    protected static ?string $model = Destinatario::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return DestinatarioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DestinatariosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDestinatarios::route('/'),
            'create' => CreateDestinatario::route('/create'),
            'edit' => EditDestinatario::route('/{record}/edit'),
        ];
    }
}
