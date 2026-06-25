<?php

namespace App\Filament\Resources\SolicitudCombustibles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SolicitudCombustiblesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('area_solicitante_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('fecha')
                    ->date()
                    ->sortable(),
                TextColumn::make('monto')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('unidad_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('distancia_km')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kilometraje_inicial')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kilometraje_final')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('solicita_tipo')
                    ->badge(),
                TextColumn::make('solicita_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('autoriza_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('recibe_tipo')
                    ->badge(),
                TextColumn::make('recibe_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
