<?php

namespace App\Filament\Admin\Resources\Admin\images;

use App\Filament\Admin\Resources\Admin\images\Pages\Createimages;
use App\Filament\Admin\Resources\Admin\images\Pages\Editimages;
use App\Filament\Admin\Resources\Admin\images\Pages\Listimages;
use App\Filament\Admin\Resources\Admin\images\Schemas\imagesForm;
use App\Filament\Admin\Resources\Admin\images\Tables\imagesTable;
use App\Models\Admin\images;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class imagesResource extends Resource
{
    protected static ?string $model = images::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return imagesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return imagesTable::configure($table);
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
            'index' => Listimages::route('/'),
            'create' => Createimages::route('/create'),
            'edit' => Editimages::route('/{record}/edit'),
        ];
    }
}
