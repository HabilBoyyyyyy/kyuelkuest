<?php

namespace App\Filament\Resources\GameSteps\Pages;

use App\Filament\Resources\GameSteps\GameStepResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGameSteps extends ListRecords
{
    protected static string $resource = GameStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
