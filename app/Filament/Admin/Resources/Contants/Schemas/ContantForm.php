<?php

namespace App\Filament\Admin\Resources\Contants\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('location')
                    ->required(),
                TextInput::make('text')
                    ->required(),
            ]);
    }
}
