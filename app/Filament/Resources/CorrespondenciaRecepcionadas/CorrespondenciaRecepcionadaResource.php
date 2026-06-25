<?php

namespace App\Filament\Resources\CorrespondenciaRecepcionadas;

use App\Filament\Resources\CorrespondenciaRecepcionadas\Pages\CreateCorrespondenciaRecepcionada;
use App\Filament\Resources\CorrespondenciaRecepcionadas\Pages\EditCorrespondenciaRecepcionada;
use App\Filament\Resources\CorrespondenciaRecepcionadas\Pages\ListCorrespondenciaRecepcionadas;
use App\Filament\Resources\CorrespondenciaRecepcionadas\Schemas\CorrespondenciaRecepcionadaForm;
use App\Filament\Resources\CorrespondenciaRecepcionadas\Tables\CorrespondenciaRecepcionadasTable;
use App\Models\CorrespondenciaRecepcionada;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CorrespondenciaRecepcionadaResource extends Resource
{
    protected static ?string $model = CorrespondenciaRecepcionada::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'folio';

    public static function form(Schema $schema): Schema
    {
        return CorrespondenciaRecepcionadaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CorrespondenciaRecepcionadasTable::configure($table);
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
            'index' => ListCorrespondenciaRecepcionadas::route('/'),
            'create' => CreateCorrespondenciaRecepcionada::route('/create'),
            'edit' => EditCorrespondenciaRecepcionada::route('/{record}/edit'),
        ];
    }
}
