<?php

namespace App\Filament\Resources\PayrollRuns\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PayrollRunForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('period_month')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('draft'),
                TextInput::make('total_gross')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('total_income_tax')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('total_employee_pension')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('total_employer_pension')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('total_net_pay')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('approved_by')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('approved_at'),
                DateTimePicker::make('paid_at'),
            ]);
    }
}

