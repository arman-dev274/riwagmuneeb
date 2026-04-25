<?php

namespace App\Filament\Admin\Resources\Navbars\Pages;

use App\Filament\Admin\Resources\Navbars\NavbarResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNavbar extends EditRecord
{
    protected static string $resource = NavbarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
