<?php

namespace App\Filament\Resources\LessonTranslations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LessonTranslationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('lesson_id')
                    ->relationship('lesson', 'id')
                    ->required(),
                TextInput::make('locale')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('objectives_json')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('analogy_md')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('technical_md')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('examples_json')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('mistakes_json')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_complete')
                    ->required(),
            ]);
    }
}
