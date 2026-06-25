<?php

namespace App\Filament\Resources\Destinatarios\Pages;

use App\Filament\Resources\Destinatarios\DestinatarioResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDestinatario extends EditRecord
{
    protected static string $resource = DestinatarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
