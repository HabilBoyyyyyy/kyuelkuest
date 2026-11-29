<?php

namespace App\Filament\Resources\GameSteps\Pages;

use App\Filament\Resources\GameSteps\GameStepResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGameStep extends EditRecord
{
    protected static string $resource = GameStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
