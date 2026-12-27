<?php

namespace App\Filament\Resources\CustomerPayments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerPaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_id')
                    ->required()
                    ->numeric(),
                TextInput::make('sales_invoice_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('number')
                    ->default(null),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('method')
                    ->required()
                    ->default('cash'),
                TextInput::make('reference')
                    ->default(null),
                TextInput::make('recorded_by')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
