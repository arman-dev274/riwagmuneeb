<?php

namespace App\Filament\Admin\Resources\Contants;

use App\Filament\Admin\Resources\Contants\Pages\CreateContant;
use App\Filament\Admin\Resources\Contants\Pages\EditContant;
use App\Filament\Admin\Resources\Contants\Pages\ListContants;
use App\Filament\Admin\Resources\Contants\Schemas\ContantForm;
use App\Filament\Admin\Resources\Contants\Tables\ContantsTable;
use App\Models\Contant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContantResource extends Resource
{
    protected static ?string $model = Contant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canCreate(): bool
    {
        return false;
    }
    public static function form(Schema $schema): Schema
    {
        return ContantForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContantsTable::configure($table);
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
            'index' => ListContants::route('/'),
            'edit' => EditContant::route('/{record}/edit'),
        ];
    }
}
