<?php

namespace App\Filament\Resources\AreaSolicitantes;

use App\Filament\Resources\AreaSolicitantes\Pages\CreateAreaSolicitante;
use App\Filament\Resources\AreaSolicitantes\Pages\EditAreaSolicitante;
use App\Filament\Resources\AreaSolicitantes\Pages\ListAreaSolicitantes;
use App\Filament\Resources\AreaSolicitantes\Schemas\AreaSolicitanteForm;
use App\Filament\Resources\AreaSolicitantes\Tables\AreaSolicitantesTable;
use App\Models\AreaSolicitante;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AreaSolicitanteResource extends Resource
{
    protected static ?string $model = AreaSolicitante::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return AreaSolicitanteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AreaSolicitantesTable::configure($table);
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
            'index' => ListAreaSolicitantes::route('/'),
            'create' => CreateAreaSolicitante::route('/create'),
            'edit' => EditAreaSolicitante::route('/{record}/edit'),
        ];
    }
}
