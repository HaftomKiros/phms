<?php

namespace App\Filament\Resources\PrintingPresses\Pages;

use App\Filament\Resources\PrintingPresses\PrintingPressResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPrintingPresses extends ListRecords
{
    protected static string $resource = PrintingPressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
