<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('supplier_id')
                    ->required()
                    ->numeric(),
                TextInput::make('number')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('draft'),
                DatePicker::make('expected_date'),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
