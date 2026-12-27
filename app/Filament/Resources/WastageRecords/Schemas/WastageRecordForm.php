<?php

namespace App\Filament\Resources\WastageRecords\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WastageRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('production_job_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('production_stage_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('inventory_item_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('reason_code')
                    ->default(null),
                TextInput::make('expected_wastage_quantity')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('wasted_quantity')
                    ->required()
                    ->numeric(),
                TextInput::make('unit')
                    ->required(),
                TextInput::make('unit_cost')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->prefix('$'),
                TextInput::make('wastage_cost')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->prefix('$'),
                TextInput::make('category')
                    ->required()
                    ->default('abnormal'),
                TextInput::make('recorded_by')
                    ->numeric()
                    ->default(null),
                Toggle::make('approved')
                    ->required(),
                TextInput::make('approved_by')
                    ->numeric()
                    ->default(null),
                TextInput::make('evidence_path')
                    ->default(null),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
