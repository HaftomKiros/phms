<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DailyOrdersChart;
use App\Filament\Widgets\MonthlySalesChart;
use App\Filament\Widgets\OrderStatusFunnel;
use App\Filament\Widgets\PressDashboardStats;
use App\Filament\Widgets\ProductionStatusChart;
use App\Filament\Widgets\ServiceBreakdownChart;
use App\Filament\Widgets\SuperAdminPressTable;
use App\Filament\Widgets\SuperAdminStats;
use App\Filament\Widgets\TopCustomersChart;
use App\Filament\Widgets\WastageMonthlyChart;
use App\Filament\Widgets\YearlySalesChart;
use App\Support\TenantContext;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static string $routePath = '/';
    protected static ?int $navigationSort = -2;

    public function getTitle(): string|Htmlable
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            $pressId = TenantContext::id();
            if ($pressId) {
                $press = TenantContext::press();
                return '🏢 '.$press->name.' (Admin View)';
            }
            return '🌐 Platform Administration';
        }

        $press = TenantContext::press();
        return $press ? $press->name.' — Dashboard' : 'Dashboard';
    }

    public function getWidgets(): array
    {
        $user = auth()->user();

        // ── Super Admin with NO press selected → Platform Dashboard ───────
        if ($user?->isSuperAdmin() && TenantContext::id() === null) {
            return [
                AccountWidget::class,
                SuperAdminStats::class,
                SuperAdminPressTable::class,
            ];
        }

        // ── Super Admin who has entered a press → Press Dashboard ─────────
        // ── All other roles → their own press dashboard ────────────────────
        return [
            AccountWidget::class,
            PressDashboardStats::class,
            MonthlySalesChart::make(['lazy' => true]),
            YearlySalesChart::make(['lazy' => true]),
            DailyOrdersChart::make(['lazy' => true]),
            OrderStatusFunnel::make(['lazy' => true]),
            ServiceBreakdownChart::make(['lazy' => true]),
            ProductionStatusChart::make(['lazy' => true]),
            TopCustomersChart::make(['lazy' => true]),
            WastageMonthlyChart::make(['lazy' => true]),
        ];
    }

    public function getColumns(): int|array
    {
        $user = auth()->user();

        // Super Admin platform view — 2 columns (stats row + full-width table)
        if ($user?->isSuperAdmin() && TenantContext::id() === null) {
            return ['sm' => 1, 'md' => 2, 'xl' => 3, '2xl' => 3];
        }

        // Press dashboard — 3 columns
        return ['sm' => 1, 'md' => 2, 'xl' => 3, '2xl' => 3];
    }
}
