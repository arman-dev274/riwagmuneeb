<?php

namespace App\Filament\Admin\Resources\Titles\Pages;

use App\Filament\Admin\Resources\Titles\TitlesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTitles extends EditRecord
{
    protected static string $resource = TitlesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function afterSave(): void
    {
        $data = $this->form->getState();
        $title = $this->record;

        // Example: normalize text
        $title->text = ucfirst($title->text);
        $title->save();
    }
}
