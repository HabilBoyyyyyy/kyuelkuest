<?php

namespace App\Filament\Resources\Badges\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BadgeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                Textarea::make('name')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('icon_key')
                    ->required(),
                TextInput::make('criteria_type')
                    ->required(),
                TextInput::make('criteria_value')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
