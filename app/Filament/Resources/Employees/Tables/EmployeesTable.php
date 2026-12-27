<?php

namespace App\Filament\Resources\Employees\Tables;

use App\Models\Employee;
use App\Services\PayrollService;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('employee_no')->label('No.')->sortable(),
            TextColumn::make('full_name')->searchable()->sortable(),
            TextColumn::make('position'),
            TextColumn::make('department'),
            TextColumn::make('employment_type')->badge()
                ->color(fn ($state) => match($state) {
                    'permanent' => 'success', 'contract' => 'warning', default => 'gray',
                }),
            TextColumn::make('basic_salary')->money('ETB')->sortable(),
            TextColumn::make('gross')->label('Gross Salary')
                ->state(fn (Employee $r) => number_format($r->grossSalary(),2).' ETB'),
            TextColumn::make('net')->label('Est. Net Pay')
                ->state(function (Employee $r) {
                    $line = PayrollService::calculateLine($r);
                    return number_format($line['net_pay'],2).' ETB';
                }),
            TextColumn::make('active')->badge()
                ->color(fn ($state) => $state ? 'success' : 'danger')
                ->formatStateUsing(fn ($state) => $state ? 'Active' : 'Inactive'),
        ])
        ->recordActions([EditAction::make()])
        ->filters([
            \Filament\Tables\Filters\SelectFilter::make('employment_type')
                ->options(['permanent'=>'Permanent','contract'=>'Contract','part_time'=>'Part-time']),
            \Filament\Tables\Filters\TernaryFilter::make('active'),
        ]);
    }
}
