<?php

namespace App\Filament\Resources\Directivos;

use App\Filament\Resources\Directivos\Pages\CreateDirectivo;
use App\Filament\Resources\Directivos\Pages\EditDirectivo;
use App\Filament\Resources\Directivos\Pages\ListDirectivos;
use App\Filament\Resources\Directivos\Schemas\DirectivoForm;
use App\Filament\Resources\Directivos\Tables\DirectivosTable;
use App\Models\Directivo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DirectivoResource extends Resource
{
    protected static ?string $model = Directivo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombres';

    public static function form(Schema $schema): Schema
    {
        return DirectivoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DirectivosTable::configure($table);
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
            'index' => ListDirectivos::route('/'),
            'create' => CreateDirectivo::route('/create'),
            'edit' => EditDirectivo::route('/{record}/edit'),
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
