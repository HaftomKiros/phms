<?php

namespace App\Filament\Resources\InventoryItems\Tables;

use App\Models\InventoryItem;
use App\Models\Warehouse;
use App\Services\StockService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InventoryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')->searchable()->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('category.name')->label('Category'),
                TextColumn::make('material_type')->badge(),
                TextColumn::make('base_unit'),
                TextColumn::make('stock_on_hand')
                    ->label('On hand')
                    ->state(fn (InventoryItem $record) => $record->stockOnHand()),
                TextColumn::make('average_cost')->money('ETB'),
                TextColumn::make('reorder_level'),
                TextColumn::make('low')
                    ->label('Stock level')
                    ->badge()
                    ->state(fn (InventoryItem $record) => $record->isLow() ? 'low' : 'ok')
                    ->color(fn (string $state) => $state === 'low' ? 'danger' : 'success'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('material_type')
                    ->options([
                        'raw' => 'Raw material', 'consumable' => 'Consumable', 'finished' => 'Finished',
                        'semi' => 'Semi-finished', 'remnant' => 'Reusable remnant',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('receiveStock')
                    ->label('Receive')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Select::make('warehouse_id')->options(fn () => Warehouse::query()->pluck('name', 'id'))->required(),
                        TextInput::make('quantity')->numeric()->minValue(0.0001)->required(),
                        TextInput::make('unit_cost')->numeric()->minValue(0)->required(),
                        TextInput::make('note')->maxLength(255),
                    ])
                    ->action(function (InventoryItem $record, array $data) {
                        StockService::postMovement(
                            item: $record,
                            type: 'receipt',
                            quantity: (float) $data['quantity'],
                            to: Warehouse::find($data['warehouse_id']),
                            unitCost: (float) $data['unit_cost'],
                            note: $data['note'] ?? null,
                        );
                        Notification::make()->title('Stock received')->success()->send();
                    }),

                Action::make('issueStock')
                    ->label('Issue')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->form([
                        Select::make('warehouse_id')->options(fn () => Warehouse::query()->pluck('name', 'id'))->required(),
                        TextInput::make('quantity')->numeric()->minValue(0.0001)->required(),
                        TextInput::make('note')->maxLength(255),
                    ])
                    ->action(function (InventoryItem $record, array $data) {
                        StockService::postMovement(
                            item: $record,
                            type: 'issue',
                            quantity: (float) $data['quantity'],
                            from: Warehouse::find($data['warehouse_id']),
                            note: $data['note'] ?? null,
                        );
                        Notification::make()->title('Stock issued')->success()->send();
                    }),

                Action::make('transferStock')
                    ->label('Transfer')
                    ->icon('heroicon-o-arrows-right-left')
                    ->form([
                        Select::make('from_warehouse_id')->options(fn () => Warehouse::query()->pluck('name', 'id'))->required(),
                        Select::make('to_warehouse_id')->options(fn () => Warehouse::query()->pluck('name', 'id'))->required(),
                        TextInput::make('quantity')->numeric()->minValue(0.0001)->required(),
                    ])
                    ->action(function (InventoryItem $record, array $data) {
                        StockService::postMovement(
                            item: $record,
                            type: 'transfer',
                            quantity: (float) $data['quantity'],
                            from: Warehouse::find($data['from_warehouse_id']),
                            to: Warehouse::find($data['to_warehouse_id']),
                        );
                        Notification::make()->title('Stock transferred')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

