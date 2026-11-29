<?php

namespace App\Filament\Resources\QuizQuestions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class QuizQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('lesson_id')
                    ->relationship('lesson', 'id')
                    ->required(),
                TextInput::make('order_index')
                    ->required()
                    ->numeric()
                    ->default(1),
                Textarea::make('question')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('options_json')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('correct_option_index')
                    ->required()
                    ->numeric(),
                Textarea::make('explanation')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
