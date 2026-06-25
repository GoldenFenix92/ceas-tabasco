<?php

namespace App\Filament\Resources\CorrespondenciaRecepcionadas\Pages;

use App\Filament\Resources\CorrespondenciaRecepcionadas\CorrespondenciaRecepcionadaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCorrespondenciaRecepcionada extends EditRecord
{
    protected static string $resource = CorrespondenciaRecepcionadaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
