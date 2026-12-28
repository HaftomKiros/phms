<?php

namespace App\Filament\Resources\PrintingPresses\Tables;

use App\Models\AuditLog;
use App\Models\PrintingPress;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PrintingPressesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('slug'),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'active' => 'success',
                        'suspended', 'rejected' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('phone'),
                TextColumn::make('email'),
                TextColumn::make('currency'),
                TextColumn::make('memberships_count')->counts('memberships')->label('Members'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending approval', 'active' => 'Active',
                        'suspended' => 'Suspended', 'rejected' => 'Rejected',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PrintingPress $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (PrintingPress $record) {
                        $record->update(['status' => 'active']);
                        AuditLog::record('press.approved', $record, null, ['status' => 'active']);
                        Notification::make()->title('Printing press activated')->success()->send();
                    }),

                Action::make('suspend')
                    ->label('Suspend')
                    ->icon('heroicon-o-pause-circle')
                    ->color('danger')
                    ->visible(fn (PrintingPress $record) => $record->status === 'active')
                    ->form([Textarea::make('status_reason')->label('Reason')->required()])
                    ->action(function (PrintingPress $record, array $data) {
                        $record->update(['status' => 'suspended', 'status_reason' => $data['status_reason']]);
                        AuditLog::record('press.suspended', $record, null, ['reason' => $data['status_reason']]);
                        Notification::make()->title('Printing press suspended')->warning()->send();
                    }),

                Action::make('reactivate')
                    ->label('Reactivate')
                    ->icon('heroicon-o-arrow-path')
                    ->visible(fn (PrintingPress $record) => $record->status === 'suspended')
                    ->requiresConfirmation()
                    ->action(function (PrintingPress $record) {
                        $record->update(['status' => 'active', 'status_reason' => null]);
                        AuditLog::record('press.reactivated', $record, null, ['status' => 'active']);
                        Notification::make()->title('Printing press reactivated')->success()->send();
                    }),
            ]);
    }
}

