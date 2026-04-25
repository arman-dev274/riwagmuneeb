<?php

namespace App\Filament\Admin\Resources\Titles\Pages;

use App\Filament\Admin\Resources\Titles\TitlesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTitles extends ListRecords
{
    protected static string $resource = TitlesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
