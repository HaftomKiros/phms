<?php

namespace App\Filament\Resources\PrintingPresses\Pages;

use App\Filament\Resources\PrintingPresses\PrintingPressResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPrintingPress extends EditRecord
{
    protected static string $resource = PrintingPressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
