<?php

namespace App\Filament\Resources\JobTickets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class JobTicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_item_id')
                    ->required()
                    ->numeric(),
                TextInput::make('number')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('open'),
                TextInput::make('department_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('assigned_to')
                    ->numeric()
                    ->default(null),
                DatePicker::make('due_date'),
                Textarea::make('instructions')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
