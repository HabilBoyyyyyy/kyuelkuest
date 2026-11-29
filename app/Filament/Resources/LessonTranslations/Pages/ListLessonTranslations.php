<?php

namespace App\Filament\Resources\LessonTranslations\Pages;

use App\Filament\Resources\LessonTranslations\LessonTranslationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLessonTranslations extends ListRecords
{
    protected static string $resource = LessonTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
