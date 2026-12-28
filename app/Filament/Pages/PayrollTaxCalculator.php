<?php

namespace App\Filament\Pages;

use App\Services\PayrollService;
use App\Support\TenantContext;
use App\Models\Employee;
use Filament\Pages\Page;

class PayrollTaxCalculator extends Page
{
    protected string $view = 'filament.pages.payroll-calculator';
    protected static string|\BackedEnum|null $navigationIcon  = 'heroicon-o-calculator';
    protected static string|\UnitEnum|null   $navigationGroup = 'Payroll';
    protected static ?string $navigationLabel = 'Tax Calculator';
    protected static ?int    $navigationSort  = 5;

    public float $basicSalary        = 5000;
    public float $transportAllowance = 0;
    public float $housingAllowance   = 0;
    public float $otherAllowance     = 0;
    public float $overtime           = 0;
    public float $bonus              = 0;

    public ?array $result = null;

    public function mount(): void { $this->calculate(); }

    public function calculate(): void
    {
        $pressId = TenantContext::id();
        if (! $pressId && ($user = auth()->user())) {
            TenantContext::resolveForSession($user);
            $pressId = TenantContext::id();
        }
        $pressId = $pressId ?? 1;

        $emp = new Employee([
            'printing_press_id'   => $pressId,
            'basic_salary'        => $this->basicSalary,
            'transport_allowance' => $this->transportAllowance,
            'housing_allowance'   => $this->housingAllowance,
            'other_allowance'     => $this->otherAllowance,
        ]);

        $this->result = PayrollService::calculateLine($emp, $this->overtime, $this->bonus);
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        if ($user->isSuperAdmin() && \App\Support\TenantContext::id() === null) return false;
        if (\App\Support\TenantContext::id() === null) {
            \App\Support\TenantContext::resolveForSession($user);
        }
        if ($user->isSuperAdmin()) return true;
        $role = \App\Support\TenantContext::membership()?->role;
        return in_array($role, ['owner', 'manager', 'accountant', 'cashier', 'production_manager'], true)
            || $user->can('finance.view');
    }
}
