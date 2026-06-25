<?php

namespace App\Filament\Resources\Destinatarios\Pages;

use App\Filament\Resources\Destinatarios\DestinatarioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDestinatarios extends ListRecords
{
    protected static string $resource = DestinatarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
