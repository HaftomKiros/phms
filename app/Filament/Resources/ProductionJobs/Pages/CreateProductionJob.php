<?php

namespace App\Filament\Resources\ProductionJobs\Pages;

use App\Filament\Resources\ProductionJobs\ProductionJobResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductionJob extends CreateRecord
{
    protected static string $resource = ProductionJobResource::class;
}
