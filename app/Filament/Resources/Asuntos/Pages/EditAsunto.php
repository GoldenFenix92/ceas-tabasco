<?php

namespace App\Filament\Resources\Asuntos\Pages;

use App\Filament\Resources\Asuntos\AsuntoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAsunto extends EditRecord
{
    protected static string $resource = AsuntoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
