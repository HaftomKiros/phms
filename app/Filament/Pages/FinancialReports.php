<?php

namespace App\Filament\Pages;

use App\Services\FinancialStatementService;
use App\Services\VatService;
use App\Support\TenantContext;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class FinancialReports extends Page
{
    protected string $view = 'filament.pages.financial-reports';
    protected static string|\BackedEnum|null $navigationIcon  = 'heroicon-o-chart-bar';
    protected static string|\UnitEnum|null   $navigationGroup = 'Finance';
    protected static ?string $navigationLabel = 'Financial Reports';
    protected static ?int    $navigationSort  = 10;

    public string $reportType = 'pl';
    public string $fromDate;
    public string $toDate;
    public string $asOfDate;
    public string $vatYear;

    public ?array $reportData = null;

    public function mount(): void
    {
        // Always resolve press context on page mount
        if (\App\Support\TenantContext::id() === null && ($user = auth()->user())) {
            \App\Support\TenantContext::resolveForSession($user);
        }

        $this->fromDate  = now()->startOfMonth()->toDateString();
        $this->toDate    = now()->toDateString();
        $this->asOfDate  = now()->toDateString();
        $this->vatYear   = (string) now()->year;
        $this->generateReport();
    }

    public function switchReportType(string $type): void
    {
        $this->reportType = $type;
        $this->reportData = null; // clear so the view shows fresh data
        $this->generateReport();
    }

    public function generateReport(): void
    {
        $pressId = TenantContext::id();
        if (! $pressId && ($user = auth()->user())) {
            TenantContext::resolveForSession($user);
            $pressId = TenantContext::id();
        }
        if (! $pressId) { $this->reportData = null; return; }

        // Cache for 90 seconds — prevents re-running heavy DB queries on every Livewire update
        $cacheKey = "fin_report.{$pressId}.{$this->reportType}.{$this->fromDate}.{$this->toDate}.{$this->asOfDate}.{$this->vatYear}";

        $this->reportData = \Illuminate\Support\Facades\Cache::remember($cacheKey, 90, function () use ($pressId) {
            return match ($this->reportType) {
                'pl'  => FinancialStatementService::profitAndLoss($pressId, Carbon::parse($this->fromDate), Carbon::parse($this->toDate)),
                'bs'  => FinancialStatementService::balanceSheet($pressId, Carbon::parse($this->asOfDate)),
                'cf'  => FinancialStatementService::cashFlow($pressId, Carbon::parse($this->fromDate), Carbon::parse($this->toDate)),
                'vat' => VatService::annualSummary($pressId, (int) $this->vatYear),
                default => null,
            };
        });
    }

    public function getTitle(): string
    {
        return match ($this->reportType) {
            'pl'  => 'Profit & Loss Statement',
            'bs'  => 'Balance Sheet',
            'cf'  => 'Cash Flow Summary',
            'vat' => 'VAT Report',
            default => 'Financial Reports',
        };
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (! $user) return false;

        // Resolve press context if not yet set (e.g. on Livewire re-render)
        if (\App\Support\TenantContext::id() === null) {
            \App\Support\TenantContext::resolveForSession($user);
        }

        // Super admins always have access
        if ($user->isSuperAdmin()) return true;

        // Owners and managers always have full access
        $role = \App\Support\TenantContext::membership()?->role;
        if (in_array($role, ['owner', 'manager', 'accountant', 'cashier'], true)) {
            return true;
        }

        return $user->can('finance.view');
    }
}
