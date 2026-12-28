<?php

namespace App\Filament\Resources\PayrollRuns\Tables;

use App\Models\PayrollRun;
use App\Services\PayrollService;
use App\Support\TenantContext;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PayrollRunsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('period_month')->label('Period')->sortable(),
            TextColumn::make('status')->badge()->color(fn ($s) => match($s) {
                'paid'=>'success','approved'=>'info','draft'=>'warning', default=>'gray',
            }),
            TextColumn::make('lines_count')->counts('lines')->label('Employees'),
            TextColumn::make('total_gross')->money('ETB')->label('Gross'),
            TextColumn::make('total_income_tax')->money('ETB')->label('Income Tax'),
            TextColumn::make('total_employee_pension')->money('ETB')->label('Emp. Pension'),
            TextColumn::make('total_employer_pension')->money('ETB')->label('Empr. Pension'),
            TextColumn::make('total_net_pay')->money('ETB')->label('Net Pay'),
        ])
        ->recordActions([
            EditAction::make(),
            Action::make('generate')
                ->label('Re-generate')
                ->icon('heroicon-o-arrow-path')
                ->visible(fn (PayrollRun $r) => $r->status === 'draft')
                ->requiresConfirmation()
                ->action(function (PayrollRun $r) {
                    PayrollService::generateRun($r->printing_press_id, $r->period_month);
                    Notification::make()->title('Payroll re-generated')->success()->send();
                }),
            Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn (PayrollRun $r) => $r->status === 'draft')
                ->requiresConfirmation()
                ->action(function (PayrollRun $r) {
                    PayrollService::approve($r);
                    Notification::make()->title('Payroll approved')->success()->send();
                }),
            Action::make('markPaid')
                ->label('Mark Paid')
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->visible(fn (PayrollRun $r) => $r->status === 'approved')
                ->requiresConfirmation()
                ->action(function (PayrollRun $r) {
                    PayrollService::markPaid($r);
                    Notification::make()->title('Payroll marked as paid')->success()->send();
                }),
        ])
        ->headerActions([
            Action::make('generateNew')
                ->label('Generate Payroll Run')
                ->icon('heroicon-o-plus')
                ->form([
                    \Filament\Forms\Components\TextInput::make('period_month')
                        ->label('Period (YYYY-MM)')
                        ->default(now()->format('Y-m'))
                        ->required()
                        ->regex('/^\d{4}-\d{2}$/'),
                ])
                ->action(function (array $data) {
                    $run = PayrollService::generateRun(TenantContext::id(), $data['period_month']);
                    Notification::make()->title('Payroll generated: '.$run->lines->count().' employees')->success()->send();
                }),
        ]);
    }
}

