<?php

namespace App\Filament\Resources\WastageRecords\Pages;

use App\Filament\Resources\WastageRecords\WastageRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWastageRecord extends EditRecord
{
    protected static string $resource = WastageRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
