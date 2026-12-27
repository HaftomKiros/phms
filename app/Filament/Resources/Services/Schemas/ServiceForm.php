<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\ServiceCategory;
use App\Models\Unit;
use App\Models\WorkflowTemplate;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('service_category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('code')
                    ->label('Service code')
                    ->helperText('Unique within this printing press'),
                Select::make('pricing_method')
                    ->required()
                    ->options([
                        'fixed' => 'Fixed price',
                        'per_item' => 'Per item / quantity',
                        'area' => 'Area (width x height x rate)',
                        'area_qty' => 'Area x quantity',
                        'length' => 'Length (per meter)',
                        'weight' => 'Weight (per kg/gram)',
                        'package' => 'Package / tier',
                        'variant' => 'Size variant',
                        'page_side' => 'Page / side based',
                        'setup_plus' => 'Setup + production',
                        'manual' => 'Manual quotation',
                    ]),
                TextInput::make('rate')->numeric()->minValue(0)->default(0)->label('Unit rate'),
                TextInput::make('setup_fee')->numeric()->minValue(0)->default(0),
                TextInput::make('minimum_charge')->numeric()->minValue(0)->default(0),
                TextInput::make('rush_fee')->numeric()->minValue(0)->default(0),
                Select::make('measurement_unit_id')
                    ->label('Measurement unit')
                    ->options(fn () => Unit::query()->pluck('symbol', 'id')),
                Repeater::make('tiers')
                    ->label('Quantity packages / tiers')
                    ->schema([
                        TextInput::make('min')->numeric()->label('From quantity'),
                        TextInput::make('max')->numeric()->label('To quantity'),
                        TextInput::make('price')->numeric()->label('Price'),
                    ])
                    ->columns(3)
                    ->collapsed()
                    ->itemLabel(fn (array $state) => ($state['min'] ?? '?').' - '.($state['max'] ?? '∞')),
                Select::make('approval_policy')
                    ->options([
                        'none' => 'No artwork approval',
                        'manager' => 'Manager approval',
                        'customer' => 'Customer approval',
                        'both' => 'Manager + customer approval',
                    ])
                    ->default('none'),
                Toggle::make('design_required'),
                Select::make('workflow_template_id')
                    ->label('Workflow template')
                    ->relationship('workflowTemplate', 'name')
                    ->searchable(),
                Textarea::make('description')->columnSpanFull(),
                Toggle::make('active')->default(true),
                DatePicker::make('created_at')->hidden(),

                Repeater::make('fields')
                    ->relationship('fields')
                    ->label('Configurable specification fields')
                    ->schema([
                        TextInput::make('label')->required(),
                        Select::make('field_type')->options([
                            'text' => 'Text', 'number' => 'Number', 'select' => 'Selection',
                            'file' => 'File', 'boolean' => 'Boolean',
                        ])->required(),
                        Select::make('unit_id')->label('Unit')
                            ->options(fn () => Unit::query()->pluck('symbol', 'id')),
                        TextInput::make('options')->label('Options (comma separated)'),
                        Toggle::make('required'),
                        TextInput::make('display_order')->numeric()->default(0),
                    ])
                    ->columns(3)
                    ->collapsed()
                    ->itemLabel(fn (array $state) => $state['label'] ?? 'Field'),

                Repeater::make('addons')
                    ->relationship('addons')
                    ->label('Optional add-ons')
                    ->schema([
                        TextInput::make('name')->required(),
                        Select::make('price_type')->options([
                            'fixed' => 'Fixed', 'per_unit' => 'Per unit', 'per_sqm' => 'Per m²',
                        ])->default('fixed'),
                        TextInput::make('amount')->numeric()->minValue(0)->required(),
                        Toggle::make('active')->default(true),
                    ])
                    ->columns(3)
                    ->collapsed()
                    ->itemLabel(fn (array $state) => $state['name'] ?? 'Add-on'),
            ])
            ->columns(2);
    }
}
