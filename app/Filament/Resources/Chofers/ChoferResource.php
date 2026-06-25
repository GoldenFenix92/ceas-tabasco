<?php

namespace App\Filament\Resources\Chofers;

use App\Filament\Resources\Chofers\Pages\CreateChofer;
use App\Filament\Resources\Chofers\Pages\EditChofer;
use App\Filament\Resources\Chofers\Pages\ListChofers;
use App\Filament\Resources\Chofers\Schemas\ChoferForm;
use App\Filament\Resources\Chofers\Tables\ChofersTable;
use App\Models\Chofer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChoferResource extends Resource
{
    protected static ?string $model = Chofer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombres';

    public static function form(Schema $schema): Schema
    {
        return ChoferForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChofersTable::configure($table);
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
            'index' => ListChofers::route('/'),
            'create' => CreateChofer::route('/create'),
            'edit' => EditChofer::route('/{record}/edit'),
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
