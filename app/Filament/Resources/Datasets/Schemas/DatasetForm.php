<?php

namespace App\Filament\Resources\Datasets\Schemas;

use App\Enums\LicenseType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DatasetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('setup_sql')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('schema_preview_json')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('source_url')
                    ->url(),
                Select::make('license_type')
                    ->options(LicenseType::class)
                    ->required(),
                Textarea::make('attribution_text')
                    ->columnSpanFull(),
            ]);
    }
}
