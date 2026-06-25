<?php

namespace App\Filament\Resources\Chofers\Pages;

use App\Filament\Resources\Chofers\ChoferResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditChofer extends EditRecord
{
    protected static string $resource = ChoferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
