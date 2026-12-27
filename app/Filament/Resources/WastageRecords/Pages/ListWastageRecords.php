<?php

namespace App\Filament\Resources\WastageRecords\Pages;

use App\Filament\Resources\WastageRecords\WastageRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWastageRecords extends ListRecords
{
    protected static string $resource = WastageRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
