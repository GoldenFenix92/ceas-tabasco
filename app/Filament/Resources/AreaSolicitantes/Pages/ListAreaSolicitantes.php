<?php

namespace App\Filament\Resources\AreaSolicitantes\Pages;

use App\Filament\Resources\AreaSolicitantes\AreaSolicitanteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAreaSolicitantes extends ListRecords
{
    protected static string $resource = AreaSolicitanteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
