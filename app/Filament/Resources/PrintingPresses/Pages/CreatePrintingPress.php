<?php

namespace App\Filament\Resources\PrintingPresses\Pages;

use App\Filament\Resources\PrintingPresses\PrintingPressResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePrintingPress extends CreateRecord
{
    protected static string $resource = PrintingPressResource::class;
}
