<?php

namespace App\Filament\Resources\GameCases\Schemas;

use App\Enums\GameType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GameCaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('level_id')
                    ->relationship('level', 'title'),
                Select::make('dataset_id')
                    ->relationship('dataset', 'name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Select::make('game_type')
                    ->options(GameType::class)
                    ->default('detective')
                    ->required(),
                Textarea::make('title')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('story_intro')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('time_limit_seconds')
                    ->numeric(),
                TextInput::make('xp_reward')
                    ->required()
                    ->numeric()
                    ->default(150),
                Toggle::make('is_published')
                    ->required(),
            ]);
    }
}
