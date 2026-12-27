<?php

namespace App\Filament\Resources\GoodsReceipts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GoodsReceiptForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('purchase_order_id')
                    ->required()
                    ->numeric(),
                TextInput::make('warehouse_id')
                    ->required()
                    ->numeric(),
                TextInput::make('number')
                    ->default(null),
                TextInput::make('status')
                    ->required()
                    ->default('posted'),
                Textarea::make('discrepancy_note')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('received_by')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
