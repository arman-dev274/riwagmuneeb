<?php

namespace App\Filament\Admin\Resources\Admin\images\Pages;

use App\Filament\Admin\Resources\Admin\images\imagesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class Listimages extends ListRecords
{
    protected static string $resource = imagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
