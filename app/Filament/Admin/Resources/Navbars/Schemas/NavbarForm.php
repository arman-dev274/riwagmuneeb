<?php

namespace App\Filament\Admin\Resources\Navbars\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Radio;
use Filament\Schemas\Schema;

class NavbarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('link')->label('Link'),
            ]);
    }
}
