<?php

namespace App\Filament\Resources\CashAccounts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CashAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('type')
                    ->required()
                    ->default('cash'),
                TextInput::make('opening_balance')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
