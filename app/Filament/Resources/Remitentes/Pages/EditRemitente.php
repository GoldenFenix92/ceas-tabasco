<?php

namespace App\Filament\Resources\Remitentes\Pages;

use App\Filament\Resources\Remitentes\RemitenteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRemitente extends EditRecord
{
    protected static string $resource = RemitenteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
