<?php

namespace App\Filament\Resources\SolicitudCombustibles;

use App\Filament\Resources\SolicitudCombustibles\Pages\CreateSolicitudCombustible;
use App\Filament\Resources\SolicitudCombustibles\Pages\EditSolicitudCombustible;
use App\Filament\Resources\SolicitudCombustibles\Pages\ListSolicitudCombustibles;
use App\Filament\Resources\SolicitudCombustibles\Schemas\SolicitudCombustibleForm;
use App\Filament\Resources\SolicitudCombustibles\Tables\SolicitudCombustiblesTable;
use App\Models\SolicitudCombustible;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SolicitudCombustibleResource extends Resource
{
    protected static ?string $model = SolicitudCombustible::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'folio';

    public static function form(Schema $schema): Schema
    {
        return SolicitudCombustibleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SolicitudCombustiblesTable::configure($table);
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
            'index' => ListSolicitudCombustibles::route('/'),
            'create' => CreateSolicitudCombustible::route('/create'),
            'edit' => EditSolicitudCombustible::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
