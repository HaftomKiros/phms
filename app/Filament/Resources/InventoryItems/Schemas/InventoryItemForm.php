<?php

namespace App\Filament\Resources\InventoryItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InventoryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('inventory_category_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('sku')
                    ->label('SKU')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('material_type')
                    ->required()
                    ->default('raw'),
                TextInput::make('base_unit')
                    ->required(),
                TextInput::make('dimension')
                    ->default(null),
                TextInput::make('reorder_level')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('average_cost')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->prefix('$'),
                TextInput::make('preferred_supplier_id')
                    ->default(null),
                DatePicker::make('expires_at'),
                Toggle::make('active')
                    ->required(),
            ]);
    }
}
