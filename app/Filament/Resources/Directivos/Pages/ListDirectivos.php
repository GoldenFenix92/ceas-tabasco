<?php

namespace App\Filament\Resources\Directivos\Pages;

use App\Filament\Resources\Directivos\DirectivoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDirectivos extends ListRecords
{
    protected static string $resource = DirectivoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
