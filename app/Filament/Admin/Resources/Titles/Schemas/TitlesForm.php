<?php

namespace App\Filament\Admin\Resources\Titles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TitlesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                ->label('Navegation bar Show this Type')
                ->options([
                    'top_navbar' => 'Top Navbar',
                    'bottom_navbar' => 'Bottom Navbar',
                    'both_side' => 'Both side',
                ])
                ->required()
                ->searchable()
                ->native(false),
                TextInput::make('text')
                    ->required(),
                
            FileUpload::make('image')
                ->label('Image')
                ->image()
                ->directory('images')
                ->disk('public'),
            ]);
    }
}
