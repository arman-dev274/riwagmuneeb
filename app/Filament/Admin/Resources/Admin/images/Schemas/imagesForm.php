<?php

namespace App\Filament\Admin\Resources\Admin\images\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class imagesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
             TextInput::make('description')
                ->label('Name')
                ->required()
                ->maxLength(255),

            FileUpload::make('image_path')
                ->label('Image')
                ->image()
                ->required()
                ->directory('images')
                ->disk('public'),

            FileUpload::make('mob_img')
                ->label('Mobile Image')
                ->image()
                ->required()
                ->directory('images')
                ->disk('public'),
            ]);
    }
}
