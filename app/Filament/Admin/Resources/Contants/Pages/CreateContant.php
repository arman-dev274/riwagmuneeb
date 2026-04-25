<?php

namespace App\Filament\Admin\Resources\Contants\Pages;

use App\Filament\Admin\Resources\Contants\ContantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContant extends CreateRecord
{
    public static function canCreate(): bool
    {
        return false;
    }
}
