<?php

namespace App\Filament\Resources\DesignTasks\Pages;

use App\Filament\Resources\DesignTasks\DesignTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDesignTasks extends ListRecords
{
    protected static string $resource = DesignTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
