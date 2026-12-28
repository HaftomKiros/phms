<?php

namespace App\Filament\Resources\Quotations\Tables;

use App\Models\Quotation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuotationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->searchable()->sortable(),
                TextColumn::make('customer.name')->searchable()->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'accepted', 'converted' => 'success',
                        'rejected', 'expired' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('items_count')->counts('items')->label('Lines'),
                TextColumn::make('total')->money('ETB')->sortable(),
                TextColumn::make('valid_until')->date()->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted',
                        'rejected' => 'Rejected', 'expired' => 'Expired', 'converted' => 'Converted',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('markSent')
                    ->label('Send')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (Quotation $record) => $record->status === 'draft')
                    ->requiresConfirmation()
                    ->action(fn (Quotation $record) => $record->update(['status' => 'sent'])),

                Action::make('convert')
                    ->label('Convert to Order')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->visible(fn (Quotation $record) => in_array($record->status, ['accepted', 'sent', 'draft']))
                    ->requiresConfirmation()
                    ->modalDescription('Creates a confirmed order with production jobs and job tickets, preserving the pricing snapshot.')
                    ->action(function (Quotation $record) {
                        $record->update(['status' => 'accepted']);
                        $order = $record->convertToOrder();
                        \Filament\Notifications\Notification::make()
                            ->title('Order '.$order->number.' created')
                            ->success()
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

