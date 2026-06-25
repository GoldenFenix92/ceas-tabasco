<?php

namespace App\Filament\Resources\Oficios\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class OficiosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tipo_oficio')
                    ->badge(),
                TextColumn::make('numero_oficio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('dia_solicitado')
                    ->date()
                    ->sortable(),
                TextColumn::make('dia_fin')
                    ->date()
                    ->sortable(),
                IconColumn::make('es_rango')
                    ->boolean(),
                TextColumn::make('nombres')
                    ->searchable(),
                TextColumn::make('apellidos')
                    ->searchable(),
                TextColumn::make('area_adscripcion')
                    ->searchable(),
                TextColumn::make('dias_totales')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('horas_solicitadas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('fecha_pase')
                    ->date()
                    ->sortable(),
                TextColumn::make('mes_solicitud')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('user_id')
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
