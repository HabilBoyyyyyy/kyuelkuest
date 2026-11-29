<?php

namespace App\Filament\Resources\Exercises\Schemas;

use App\Enums\ExerciseCheckType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExerciseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('lesson_id')
                    ->relationship('lesson', 'id')
                    ->required(),
                Select::make('dataset_id')
                    ->relationship('dataset', 'name')
                    ->required(),
                TextInput::make('order_index')
                    ->required()
                    ->numeric()
                    ->default(1),
                Textarea::make('prompt')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('starter_sql')
                    ->columnSpanFull(),
                Textarea::make('reference_solution_sql')
                    ->required()
                    ->columnSpanFull(),
                Select::make('check_type')
                    ->options(ExerciseCheckType::class)
                    ->default('select_result')
                    ->required(),
                Textarea::make('verify_query_sql')
                    ->columnSpanFull(),
                Toggle::make('order_sensitive')
                    ->required(),
                Toggle::make('strict_column_names')
                    ->required(),
                Textarea::make('hints_json')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('xp_reward')
                    ->required()
                    ->numeric()
                    ->default(50),
            ]);
    }
}
