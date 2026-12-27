<?php

namespace App\Filament\Resources\Quotations\Schemas;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Service;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuotationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->label('Customer')
                    ->options(fn () => Customer::query()->orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('branch_id')
                    ->label('Branch')
                    ->options(fn () => Branch::query()->pluck('name', 'id')),
                DatePicker::make('valid_until')->default(now()->addDays(15)),
                Textarea::make('notes')->columnSpanFull(),

                Repeater::make('items')
                    ->label('Quotation lines')
                    ->schema([
                        Select::make('service_id')
                            ->options(fn () => Service::query()->where('active', true)->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        TextInput::make('quantity')->numeric()->minValue(0)->default(1),
                        TextInput::make('width')->numeric()->label('Width (m)')->minValue(0),
                        TextInput::make('height')->numeric()->label('Height (m)')->minValue(0),
                        TextInput::make('length')->numeric()->label('Length (m)')->minValue(0),
                        TextInput::make('weight')->numeric()->label('Weight (kg)')->minValue(0),
                        TextInput::make('pages')->numeric()->label('Pages'),
                        TextInput::make('sides')->numeric()->label('Sides')->default(1),
                        TextInput::make('discount_percent')->numeric()->minValue(0)->maxValue(100)->default(0),
                        TextInput::make('tax_percent')->numeric()->minValue(0)->maxValue(100)->default(0),
                        Toggle::make('urgent')->label('Urgent'),
                        TextInput::make('manual_price')->numeric()->label('Manual price (manual method only)'),
                    ])
                    ->columns(4)
                    ->columnSpanFull()
                    ->minItems(1)
                    ->required(),
            ])
            ->columns(2);
    }
}
