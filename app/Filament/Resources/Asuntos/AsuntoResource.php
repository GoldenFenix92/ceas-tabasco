<?php

namespace App\Filament\Resources\Asuntos;

use App\Filament\Resources\Asuntos\Pages\CreateAsunto;
use App\Filament\Resources\Asuntos\Pages\EditAsunto;
use App\Filament\Resources\Asuntos\Pages\ListAsuntos;
use App\Filament\Resources\Asuntos\Schemas\AsuntoForm;
use App\Filament\Resources\Asuntos\Tables\AsuntosTable;
use App\Models\Asunto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AsuntoResource extends Resource
{
    protected static ?string $model = Asunto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return AsuntoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AsuntosTable::configure($table);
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
            'index' => ListAsuntos::route('/'),
            'create' => CreateAsunto::route('/create'),
            'edit' => EditAsunto::route('/{record}/edit'),
        ];
    }
}
