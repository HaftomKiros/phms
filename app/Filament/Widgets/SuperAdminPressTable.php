<?php

namespace App\Filament\Widgets;

use App\Models\AuditLog;
use App\Models\PrintingPress;
use App\Support\TenantContext;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/**
 * Platform admin: list all presses with quick actions.
 * Shown only on the Super Admin dashboard.
 */
class SuperAdminPressTable extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(PrintingPress::query()->withCount('memberships'))
            ->heading('All Printing Presses')
            ->description('Click "Enter Press" to manage a press as platform admin')
            ->columns([
                TextColumn::make('name')->searchable()->sortable()->weight('bold'),
                TextColumn::make('slug')->color('gray'),
                TextColumn::make('status')->badge()
                    ->color(fn ($state) => match($state) {
                        'active'    => 'success',
                        'pending'   => 'warning',
                        'suspended' => 'danger',
                        default     => 'gray',
                    }),
                TextColumn::make('contact_name')->label('Owner'),
                TextColumn::make('phone'),
                TextColumn::make('currency')->badge()->color('info'),
                TextColumn::make('memberships_count')->label('Staff'),
                TextColumn::make('created_at')->date()->label('Registered')->sortable(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options(['pending'=>'Pending','active'=>'Active','suspended'=>'Suspended','rejected'=>'Rejected']),
            ])
            ->recordActions([
                // ── Enter Press ───────────────────────────────────
                Action::make('enter')
                    ->label('Enter Press')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('primary')
                    ->visible(fn (PrintingPress $r) => $r->status === 'active')
                    ->action(function (PrintingPress $record) {
                        // Set press context in session so the full press dashboard loads
                        session(['current_press_id' => $record->id]);
                        app(TenantContext::class)->setPressId($record->id);
                        Notification::make()
                            ->title('Entered: '.$record->name)
                            ->body('You are now viewing this press. Navigate any module.')
                            ->success()->send();
                        // Redirect to dashboard in this press context
                        return redirect()->route('filament.admin.pages.dashboard');
                    }),

                // ── Approve ───────────────────────────────────────
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (PrintingPress $r) => $r->status === 'pending')
                    ->requiresConfirmation()
                    ->modalDescription('Activate this press? The owner will be able to log in and use the system.')
                    ->action(function (PrintingPress $record) {
                        $record->update(['status' => 'active']);
                        AuditLog::record('press.approved', $record, null, ['status' => 'active']);
                        Notification::make()->title($record->name.' activated')->success()->send();
                    }),

                // ── Suspend ───────────────────────────────────────
                Action::make('suspend')
                    ->label('Suspend')
                    ->icon('heroicon-o-pause-circle')
                    ->color('warning')
                    ->visible(fn (PrintingPress $r) => $r->status === 'active')
                    ->form([
                        Textarea::make('status_reason')
                            ->label('Reason for suspension')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (PrintingPress $record, array $data) {
                        $record->update(['status' => 'suspended', 'status_reason' => $data['status_reason']]);
                        AuditLog::record('press.suspended', $record, null, ['reason' => $data['status_reason']]);
                        Notification::make()->title($record->name.' suspended')->warning()->send();
                    }),

                // ── Reactivate ────────────────────────────────────
                Action::make('reactivate')
                    ->label('Reactivate')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->visible(fn (PrintingPress $r) => $r->status === 'suspended')
                    ->requiresConfirmation()
                    ->action(function (PrintingPress $record) {
                        $record->update(['status' => 'active', 'status_reason' => null]);
                        AuditLog::record('press.reactivated', $record, null, ['status' => 'active']);
                        Notification::make()->title($record->name.' reactivated')->success()->send();
                    }),

                // ── Reject ────────────────────────────────────────
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (PrintingPress $r) => $r->status === 'pending')
                    ->form([
                        Textarea::make('status_reason')->label('Rejection reason')->required()->rows(3),
                    ])
                    ->action(function (PrintingPress $record, array $data) {
                        $record->update(['status' => 'rejected', 'status_reason' => $data['status_reason']]);
                        AuditLog::record('press.rejected', $record, null, ['reason' => $data['status_reason']]);
                        Notification::make()->title($record->name.' rejected')->danger()->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
