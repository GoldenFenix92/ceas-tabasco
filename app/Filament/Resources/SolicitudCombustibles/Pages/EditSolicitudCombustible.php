<?php

namespace App\Filament\Resources\SolicitudCombustibles\Pages;

use App\Filament\Resources\SolicitudCombustibles\SolicitudCombustibleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSolicitudCombustible extends EditRecord
{
    protected static string $resource = SolicitudCombustibleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
