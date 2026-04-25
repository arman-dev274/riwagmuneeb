<?php

namespace App\Filament\Admin\Resources\Contants\Pages;

use App\Filament\Admin\Resources\Contants\ContantResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditContant extends EditRecord
{
    protected static string $resource = ContantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
