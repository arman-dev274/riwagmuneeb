<?php

namespace App\Filament\Admin\Resources\Titles;

use App\Filament\Admin\Resources\Titles\Pages\CreateTitles;
use App\Filament\Admin\Resources\Titles\Pages\EditTitles;
use App\Filament\Admin\Resources\Titles\Pages\ListTitles;
use App\Filament\Admin\Resources\Titles\Schemas\TitlesForm;
use App\Filament\Admin\Resources\Titles\Tables\TitlesTable;
use App\Models\Titles;
use Filament\Panel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TitlesResource extends Resource
{
     protected static ?string $model = Titles::class;


    public static function getSlug(?Panel $panel = null): string
    {
        return 'category';
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

     public static function getModelLabel(): string
    {
        return 'Categories';
    }

    public static function getPluralModelLabel(): string
    {
        return 'All Categories';
    }
    public static function getNavigationLabel(): string
    {
        return 'Category';
    }


    public static function form(Schema $schema): Schema
    {
        return TitlesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TitlesTable::configure($table);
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
            'index' => ListTitles::route('/'),
            'create' => CreateTitles::route('/create'),
            'edit' => EditTitles::route('/{record}/edit'),
        ];
    }
}
