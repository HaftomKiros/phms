<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('expense_category_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('branch_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('description')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('method')
                    ->required()
                    ->default('cash'),
                DatePicker::make('spent_on')
                    ->required(),
                TextInput::make('recorded_by')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
