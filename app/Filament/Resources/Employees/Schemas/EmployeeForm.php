<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Branch;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('employee_no')->label('Employee No.')->maxLength(40),
            TextInput::make('full_name')->required()->maxLength(255),
            TextInput::make('position')->maxLength(100),
            Select::make('department')->options([
                'Sales'=>'Sales','Design'=>'Design','Production'=>'Production',
                'Store'=>'Store','Finance'=>'Finance','Delivery'=>'Delivery','Management'=>'Management',
            ]),
            Select::make('branch_id')->label('Branch')
                ->options(fn () => Branch::query()->pluck('name','id')),
            Select::make('employment_type')->options([
                'permanent'=>'Permanent','contract'=>'Contract','part_time'=>'Part-time',
            ])->default('permanent'),
            TextInput::make('tin_number')->label('TIN Number')->maxLength(60),
            TextInput::make('pension_number')->maxLength(60),
            TextInput::make('basic_salary')->numeric()->prefix('ETB')->required()->minValue(0),
            TextInput::make('transport_allowance')->numeric()->prefix('ETB')->default(0),
            TextInput::make('housing_allowance')->numeric()->prefix('ETB')->default(0),
            TextInput::make('other_allowance')->numeric()->prefix('ETB')->default(0),
            DatePicker::make('joined_date'),
            DatePicker::make('terminated_date'),
            TextInput::make('bank_name')->maxLength(100),
            TextInput::make('bank_account')->maxLength(60),
            Toggle::make('active')->default(true),
        ])->columns(2);
    }
}
