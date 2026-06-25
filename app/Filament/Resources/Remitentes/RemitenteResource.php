<?php

namespace App\Filament\Resources\Remitentes;

use App\Filament\Resources\Remitentes\Pages\CreateRemitente;
use App\Filament\Resources\Remitentes\Pages\EditRemitente;
use App\Filament\Resources\Remitentes\Pages\ListRemitentes;
use App\Filament\Resources\Remitentes\Schemas\RemitenteForm;
use App\Filament\Resources\Remitentes\Tables\RemitentesTable;
use App\Models\Remitente;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RemitenteResource extends Resource
{
    protected static ?string $model = Remitente::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return RemitenteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RemitentesTable::configure($table);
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
            'index' => ListRemitentes::route('/'),
            'create' => CreateRemitente::route('/create'),
            'edit' => EditRemitente::route('/{record}/edit'),
        ];
    }
}
