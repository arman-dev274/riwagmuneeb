<?php

namespace App\Filament\Admin\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
              TextInput::make('product_name')
            ->required(),

        TextInput::make('vendor')
            ->required(),

        Textarea::make('text'),

        Select::make('category_id')
            ->relationship('category', 'text')
            ->required(),

        TextInput::make('price')
            ->numeric()
            ->required(),

        FileUpload::make('images')
            ->multiple()
            ->image()
            ->directory('products')
            ->disk('public')
            ->reorderable()
            ->preserveFilenames(),
            Repeater::make('variants')
            ->schema([
                TextInput::make('size')->required(),
                TextInput::make('color'),
                TextInput::make('discount_price'),
                TextInput::make('stock')
                    ->numeric()
                    ->required(),
            ])
            ->relationship() // if using relation OR handle manually
            ->defaultItems(1),
        ]);
    }
}