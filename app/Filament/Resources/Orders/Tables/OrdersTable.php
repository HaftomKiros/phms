<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Customer;
use App\Models\Order;
use App\Models\SalesInvoice;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('customer.name')->searchable()->sortable(),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('due_date')->date()->sortable(),
                TextColumn::make('total')->money('ETB')->sortable(),
                TextColumn::make('paid_total')->label('Paid')->money('ETB'),
                TextColumn::make('outstanding')
                    ->label('Outstanding')
                    ->state(fn (Order $record) => $record->outstanding())
                    ->money('ETB'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'confirmed' => 'Confirmed', 'in_production' => 'In production',
                        'partially_delivered' => 'Partially delivered', 'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('issueInvoice')
                    ->label('Issue Invoice')
                    ->icon('heroicon-o-document-text')
                    ->visible(fn (Order $record) => ! $record->invoices()->exists())
                    ->requiresConfirmation()
                    ->action(function (Order $record) {
                        $invoice = SalesInvoice::issueFor($record);
                        Notification::make()->title('Invoice '.$invoice->number.' issued')->success()->send();
                    }),

                Action::make('recordPayment')
                    ->label('Record Payment')
                    ->icon('heroicon-o-banknotes')
                    ->visible(fn (Order $record) => $record->outstanding() > 0)
                    ->form([
                        Select::make('method')->options([
                            'cash' => 'Cash', 'bank' => 'Bank transfer', 'card' => 'Card', 'other' => 'Other',
                        ])->required(),
                        TextInput::make('amount')->numeric()->minValue(0.01)->required(),
                        TextInput::make('reference')->maxLength(120),
                    ])
                    ->action(function (Order $record, array $data) {
                        $invoice = $record->invoices()->first();
                        \App\Models\CustomerPayment::record(
                            customer: Customer::find($record->customer_id),
                            amount: (float) $data['amount'],
                            method: $data['method'],
                            invoice: $invoice,
                            reference: $data['reference'] ?? null,
                        );
                        Notification::make()->title('Payment recorded')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

