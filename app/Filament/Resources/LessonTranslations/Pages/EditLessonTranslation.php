<?php

namespace App\Filament\Resources\LessonTranslations\Pages;

use App\Filament\Resources\LessonTranslations\LessonTranslationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLessonTranslation extends EditRecord
{
    protected static string $resource = LessonTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
