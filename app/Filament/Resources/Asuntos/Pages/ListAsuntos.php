<?php

namespace App\Filament\Resources\Asuntos\Pages;

use App\Filament\Resources\Asuntos\AsuntoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAsuntos extends ListRecords
{
    protected static string $resource = AsuntoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
