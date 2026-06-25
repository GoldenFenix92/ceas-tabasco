<?php

namespace App\Filament\Resources\AreaSolicitantes\Pages;

use App\Filament\Resources\AreaSolicitantes\AreaSolicitanteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAreaSolicitante extends EditRecord
{
    protected static string $resource = AreaSolicitanteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
