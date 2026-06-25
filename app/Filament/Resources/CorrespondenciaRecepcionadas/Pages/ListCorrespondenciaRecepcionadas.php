<?php

namespace App\Filament\Resources\CorrespondenciaRecepcionadas\Pages;

use App\Filament\Resources\CorrespondenciaRecepcionadas\CorrespondenciaRecepcionadaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCorrespondenciaRecepcionadas extends ListRecords
{
    protected static string $resource = CorrespondenciaRecepcionadaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
