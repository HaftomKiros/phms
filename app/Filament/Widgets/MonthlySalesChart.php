<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MonthlySalesChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 2;
    protected string $color = 'info';
    protected ?string $heading = 'Monthly Revenue vs Payments Received';
    protected ?string $description = 'Last 12 months — invoiced vs actually collected';
    public ?string $filter = 'revenue';

    protected function getFilters(): ?array
    {
        return [
            'revenue'  => 'Revenue (invoiced)',
            'payments' => 'Payments collected',
            'both'     => 'Both',
        ];
    }

    protected function getData(): array
    {
        $pid      = $this->pressId();
        $currency = TenantContext::currency();
        $filter   = $this->filter ?? 'revenue';

        return Cache::remember("widget.monthly_sales.{$pid}.{$filter}", 120, function () use ($pid, $currency, $filter) {

            // 1 query for all 12 months of orders (instead of 12 loops)
            $orderRows = DB::select("
                SELECT DATE_FORMAT(created_at,'%Y-%m') AS ym, SUM(total) AS total
                FROM orders
                WHERE printing_press_id = ?
                  AND created_at >= ?
                  AND deleted_at IS NULL
                GROUP BY ym
            ", [$pid, now()->subMonths(11)->startOfMonth()->toDateTimeString()]);
            $orderMap = collect($orderRows)->keyBy('ym');

            // 1 query for all 12 months of payments
            $payRows = DB::select("
                SELECT DATE_FORMAT(created_at,'%Y-%m') AS ym, SUM(amount) AS total
                FROM customer_payments
                WHERE printing_press_id = ?
                  AND created_at >= ?
                GROUP BY ym
            ", [$pid, now()->subMonths(11)->startOfMonth()->toDateTimeString()]);
            $payMap = collect($payRows)->keyBy('ym');

            $labels = [];
            $revenue = [];
            $payments = [];

            for ($i = 11; $i >= 0; $i--) {
                $month    = now()->subMonths($i);
                $ym       = $month->format('Y-m');
                $labels[] = $month->format('M Y');
                $revenue[]  = round((float) ($orderMap->get($ym)?->total ?? 0), 2);
                $payments[] = round((float) ($payMap->get($ym)?->total  ?? 0), 2);
            }

            $datasets = [];
            if (in_array($filter, ['revenue', 'both', null])) {
                $datasets[] = ['label' => "Revenue ({$currency})", 'data' => $revenue,
                    'backgroundColor' => 'rgba(14,165,233,.15)', 'borderColor' => '#0ea5e9',
                    'fill' => true, 'tension' => 0.4, 'pointRadius' => 4];
            }
            if (in_array($filter, ['payments', 'both'])) {
                $datasets[] = ['label' => "Collected ({$currency})", 'data' => $payments,
                    'backgroundColor' => 'rgba(16,185,129,.12)', 'borderColor' => '#10b981',
                    'fill' => true, 'tension' => 0.4, 'pointRadius' => 4];
            }

            return ['datasets' => $datasets, 'labels' => $labels];
        });
    }

    protected function getType(): string { return 'line'; }
    protected function getOptions(): array {
        return ['scales' => ['y' => ['beginAtZero' => true]],
                'plugins' => ['legend' => ['display' => true], 'tooltip' => ['mode' => 'index', 'intersect' => false]]];
    }
}
