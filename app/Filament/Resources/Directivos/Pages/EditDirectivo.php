<?php

namespace App\Filament\Resources\Directivos\Pages;

use App\Filament\Resources\Directivos\DirectivoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDirectivo extends EditRecord
{
    protected static string $resource = DirectivoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
