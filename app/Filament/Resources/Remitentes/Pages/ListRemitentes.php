<?php

namespace App\Filament\Resources\Remitentes\Pages;

use App\Filament\Resources\Remitentes\RemitenteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRemitentes extends ListRecords
{
    protected static string $resource = RemitenteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
