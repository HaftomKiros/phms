<?php

namespace App\Filament\Resources\QualityInspections\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class QualityInspectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('production_job_id')
                    ->required()
                    ->numeric(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('inspected_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('passed_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('rejected_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('defect_type')
                    ->default(null),
                TextInput::make('inspected_by')
                    ->numeric()
                    ->default(null),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
