<?php

namespace App\Filament\Admin\Resources\Admin\images\Pages;

use App\Filament\Admin\Resources\Admin\images\imagesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class Editimages extends EditRecord
{
    protected static string $resource = imagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
