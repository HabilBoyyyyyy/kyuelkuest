<?php

namespace App\Filament\Resources\Lessons\Schemas;

use App\Enums\ContentStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('module_id')
                    ->relationship('module', 'title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('order_index')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(ContentStatus::class)
                    ->default('draft')
                    ->required(),
                TextInput::make('xp_reward')
                    ->required()
                    ->numeric()
                    ->default(50),
                Textarea::make('sources_json')
                    ->columnSpanFull(),
            ]);
    }
}
