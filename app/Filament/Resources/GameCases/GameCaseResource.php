<?php

namespace App\Filament\Resources\GameCases;

use App\Filament\Resources\GameCases\Pages\CreateGameCase;
use App\Filament\Resources\GameCases\Pages\EditGameCase;
use App\Filament\Resources\GameCases\Pages\ListGameCases;
use App\Filament\Resources\GameCases\Schemas\GameCaseForm;
use App\Filament\Resources\GameCases\Tables\GameCasesTable;
use App\Models\GameCase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GameCaseResource extends Resource
{
    protected static ?string $model = GameCase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return GameCaseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GameCasesTable::configure($table);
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
            'index' => ListGameCases::route('/'),
            'create' => CreateGameCase::route('/create'),
            'edit' => EditGameCase::route('/{record}/edit'),
        ];
    }
}
