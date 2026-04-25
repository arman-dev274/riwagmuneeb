<?php

namespace App\Filament\Admin\Resources\Logos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

use Filament\Schemas\Schema;

class LogoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                ->label('Logo Image')
                ->image()
                ->disk('public'),
            ]);
    }
}
