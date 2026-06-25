<?php

namespace App\Filament\Resources\Chofers\Pages;

use App\Filament\Resources\Chofers\ChoferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChofers extends ListRecords
{
    protected static string $resource = ChoferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
