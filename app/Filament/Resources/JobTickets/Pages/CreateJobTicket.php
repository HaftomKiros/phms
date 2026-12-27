<?php

namespace App\Filament\Resources\JobTickets\Pages;

use App\Filament\Resources\JobTickets\JobTicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJobTicket extends CreateRecord
{
    protected static string $resource = JobTicketResource::class;
}
