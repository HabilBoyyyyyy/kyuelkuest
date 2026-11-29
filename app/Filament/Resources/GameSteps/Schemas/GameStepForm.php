<?php

namespace App\Filament\Resources\GameSteps\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GameStepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('game_case_id')
                    ->relationship('gameCase', 'title')
                    ->required(),
                TextInput::make('step_order')
                    ->required()
                    ->numeric(),
                Textarea::make('narrative')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('prompt')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('reference_solution_sql')
                    ->columnSpanFull(),
                Textarea::make('verify_query_sql')
                    ->columnSpanFull(),
                Toggle::make('order_sensitive')
                    ->required(),
                TextInput::make('expected_answer_text'),
                Textarea::make('hints_json')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
