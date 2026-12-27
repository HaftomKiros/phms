<?php

namespace App\Filament\Resources\ProductionJobs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductionJobForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_item_id')
                    ->required()
                    ->numeric(),
                TextInput::make('job_ticket_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('workflow_template_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('number')
                    ->default(null),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('planned_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('good_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('rejected_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('work_center_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('branch_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('assigned_to')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('scheduled_at'),
                DateTimePicker::make('started_at'),
                DateTimePicker::make('completed_at'),
            ]);
    }
}
