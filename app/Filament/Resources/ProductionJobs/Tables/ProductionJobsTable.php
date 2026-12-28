<?php

namespace App\Filament\Resources\ProductionJobs\Tables;

use App\Models\InventoryItem;
use App\Models\ProductionJob;
use App\Models\Warehouse;
use App\Services\WastageService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductionJobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('orderItem.service.name')->label('Service'),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'completed' => 'success',
                        'on_hold', 'cancelled' => 'danger',
                        'in_progress', 'scheduled' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('planned_quantity')->label('Planned')->numeric(),
                TextColumn::make('good_quantity')->label('Good')->numeric(),
                TextColumn::make('rejected_quantity')->label('Rejected')->numeric(),
                TextColumn::make('artwork')->label('Artwork')
                    ->badge()
                    ->state(fn (ProductionJob $record) => $record->artworkApproved() ? 'approved' : 'pending')
                    ->color(fn (string $state) => $state === 'approved' ? 'success' : 'danger'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending', 'scheduled' => 'Scheduled', 'in_progress' => 'In progress',
                        'on_hold' => 'On hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('start')
                    ->label('Start')
                    ->icon('heroicon-o-play')
                    ->visible(fn (ProductionJob $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (ProductionJob $record) {
                        $record->start();
                        $stage = $record->stages()->where('status', 'pending')->orderBy('sequence')->first();
                        $stage?->transition('in_progress');
                        Notification::make()->title('Production started')->success()->send();
                    }),

                Action::make('advanceStage')
                    ->label('Advance Stage')
                    ->icon('heroicon-o-forward')
                    ->visible(fn (ProductionJob $record) => $record->status !== 'completed')
                    ->form([
                        TextInput::make('good_quantity')->numeric()->minValue(0)->label('Good output quantity'),
                        TextInput::make('rejected_quantity')->numeric()->minValue(0)->label('Rejected quantity'),
                        TextInput::make('reason')->maxLength(255),
                    ])
                    ->action(function (ProductionJob $record, array $data) {
                        if (($data['good_quantity'] ?? 0) > 0) {
                            $record->recordOutput((float) $data['good_quantity'], (float) ($data['rejected_quantity'] ?? 0));
                        }
                        $stage = $record->stages()->where('status', 'in_progress')->orderByDesc('sequence')->first()
                            ?? $record->stages()->where('status', 'pending')->orderBy('sequence')->first();
                        abort_unless((bool) $stage, 422, 'No remaining stages.');
                        $stage->transition('completed', $data['reason'] ?? null);
                        Notification::make()->title('Stage "'.$stage->name.'" completed')->success()->send();
                    }),

                Action::make('recordWastage')
                    ->label('Record Wastage')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('danger')
                    ->visible(fn (ProductionJob $record) => $record->status !== 'completed')
                    ->form([
                        TextInput::make('wasted_quantity')->numeric()->minValue(0.0001)->required(),
                        TextInput::make('unit')->default('pcs')->required()->maxLength(20),
                        Select::make('category')->options(['normal' => 'Normal process waste', 'abnormal' => 'Abnormal / avoidable'])->default('abnormal'),
                        Select::make('reason_code')->options([
                            'setup' => 'Setup', 'trimming' => 'Trimming', 'cutting_error' => 'Cutting error',
                            'print_defect' => 'Print defect', 'color_mismatch' => 'Color mismatch',
                            'machine_issue' => 'Machine issue', 'material_defect' => 'Material defect',
                            'customer_change' => 'Customer change', 'test_print' => 'Test print', 'other' => 'Other',
                        ]),
                        Select::make('inventory_item_id')->label('Material')
                            ->options(fn () => InventoryItem::query()->orderBy('sku')->pluck('name', 'id')),
                        Select::make('warehouse_id')->label('Warehouse')
                            ->options(fn () => Warehouse::query()->pluck('name', 'id')),
                        TextInput::make('expected_wastage')->numeric()->minValue(0)->label('Expected wastage quantity'),
                    ])
                    ->action(function (ProductionJob $record, array $data) {
                        $recorded = WastageService::record(
                            job: $record,
                            wastedQuantity: (float) $data['wasted_quantity'],
                            unit: $data['unit'],
                            category: $data['category'] ?? 'abnormal',
                            item: isset($data['inventory_item_id']) ? InventoryItem::find($data['inventory_item_id']) : null,
                            warehouse: isset($data['warehouse_id']) ? Warehouse::find($data['warehouse_id']) : null,
                            reasonCode: $data['reason_code'] ?? null,
                            expectedWastage: (float) ($data['expected_wastage'] ?? 0),
                        );
                        Notification::make()
                            ->title('Wastage recorded (cost '.$recorded->wastage_cost.')')
                            ->warning()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

