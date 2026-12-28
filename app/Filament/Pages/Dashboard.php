<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DailyOrdersChart;
use App\Filament\Widgets\MonthlySalesChart;
use App\Filament\Widgets\OrderStatusFunnel;
use App\Filament\Widgets\PressDashboardStats;
use App\Filament\Widgets\ProductionStatusChart;
use App\Filament\Widgets\ServiceBreakdownChart;
use App\Filament\Widgets\TopCustomersChart;
use App\Filament\Widgets\WastageMonthlyChart;
use App\Filament\Widgets\YearlySalesChart;
use App\Support\TenantContext;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\WidgetConfiguration;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    protected static string $routePath = '/';
    protected static ?int $navigationSort = -2;

    public function getTitle(): string|Htmlable
    {
        $press = TenantContext::press();
        return $press ? $press->name.' — Dashboard' : 'Dashboard';
    }

    public function getWidgets(): array
    {
        return [
            // Stats load immediately (fast — single cached SQL)
            AccountWidget::class,
            PressDashboardStats::class,

            // Charts load lazily after the page renders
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
        return [
            'sm'  => 1,
            'md'  => 2,
            'xl'  => 3,
            '2xl' => 3,
        ];
    }
}
