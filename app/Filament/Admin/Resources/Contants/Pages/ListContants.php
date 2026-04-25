<?php

namespace App\Filament\Admin\Resources\Contants\Pages;

use App\Filament\Admin\Resources\Contants\ContantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContants extends ListRecords
{
    protected static string $resource = ContantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
