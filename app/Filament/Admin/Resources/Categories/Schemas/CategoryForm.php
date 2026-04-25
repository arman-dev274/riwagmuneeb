<?php

namespace App\Filament\Admin\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                   Select::make('product_id')
                    ->label('Product')
                    ->multiple()
                    ->searchable()
                     ->options(
                         \App\Models\Product::query()
                            ->get()
                            ->mapWithKeys(fn ($p) => [
                                $p->id => "{$p->product_name} | Price: {$p->price}"
                            ])
                    )
                    ->required(),
            ]);
    }
}
