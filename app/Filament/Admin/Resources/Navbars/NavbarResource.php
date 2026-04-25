<?php

namespace App\Filament\Admin\Resources\Navbars;

use App\Filament\Admin\Resources\Navbars\Pages\CreateNavbar;
use App\Filament\Admin\Resources\Navbars\Pages\EditNavbar;
use App\Filament\Admin\Resources\Navbars\Pages\ListNavbars;
use App\Filament\Admin\Resources\Navbars\Schemas\NavbarForm;
use App\Filament\Admin\Resources\Navbars\Tables\NavbarsTable;
use App\Models\Navbar;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NavbarResource extends Resource
{
    protected static ?string $model = Navbar::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getPluralModelLabel(): string
    {
        return 'Navbar only Show the Laptop';
    }
    public static function getNavigationLabel(): string
    {
        return 'Navbar';
    }
    public static function form(Schema $schema): Schema
    {
        return NavbarForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NavbarsTable::configure($table);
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
            'index' => ListNavbars::route('/'),
            'create' => CreateNavbar::route('/create'),
            'edit' => EditNavbar::route('/{record}/edit'),
        ];
    }
}
