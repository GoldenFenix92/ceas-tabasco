<?php

namespace App\Filament\Resources\SolicitudCombustibles\Pages;

use App\Filament\Resources\SolicitudCombustibles\SolicitudCombustibleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSolicitudCombustibles extends ListRecords
{
    protected static string $resource = SolicitudCombustibleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
