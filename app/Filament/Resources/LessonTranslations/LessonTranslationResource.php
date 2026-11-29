<?php

namespace App\Filament\Resources\LessonTranslations;

use App\Filament\Resources\LessonTranslations\Pages\CreateLessonTranslation;
use App\Filament\Resources\LessonTranslations\Pages\EditLessonTranslation;
use App\Filament\Resources\LessonTranslations\Pages\ListLessonTranslations;
use App\Filament\Resources\LessonTranslations\Schemas\LessonTranslationForm;
use App\Filament\Resources\LessonTranslations\Tables\LessonTranslationsTable;
use App\Models\LessonTranslation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LessonTranslationResource extends Resource
{
    protected static ?string $model = LessonTranslation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return LessonTranslationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LessonTranslationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLessonTranslations::route('/'),
            'create' => CreateLessonTranslation::route('/create'),
            'edit' => EditLessonTranslation::route('/{record}/edit'),
        ];
    }
}
