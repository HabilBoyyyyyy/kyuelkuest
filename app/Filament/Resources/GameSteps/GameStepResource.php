<?php

namespace App\Filament\Resources\GameSteps;

use App\Filament\Resources\GameSteps\Pages\CreateGameStep;
use App\Filament\Resources\GameSteps\Pages\EditGameStep;
use App\Filament\Resources\GameSteps\Pages\ListGameSteps;
use App\Filament\Resources\GameSteps\Schemas\GameStepForm;
use App\Filament\Resources\GameSteps\Tables\GameStepsTable;
use App\Models\GameStep;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GameStepResource extends Resource
{
    protected static ?string $model = GameStep::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return GameStepForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GameStepsTable::configure($table);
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
            'index' => ListGameSteps::route('/'),
            'create' => CreateGameStep::route('/create'),
            'edit' => EditGameStep::route('/{record}/edit'),
        ];
    }
}
