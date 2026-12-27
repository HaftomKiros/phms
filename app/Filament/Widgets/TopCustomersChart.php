<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\Order;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;

class TopCustomersChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 8;
    protected string $color = 'success';
    protected ?string $heading = 'Top 8 Customers by Revenue';
    protected ?string $description = 'All-time revenue per customer';

    protected function getData(): array
    {
        $pid      = $this->pressId();
        $currency = TenantContext::currency();

        $rows = Order::withoutGlobalScope('press')
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->where('orders.printing_press_id', $pid)
            ->selectRaw('customers.name as customer_name, SUM(orders.total) as revenue, SUM(orders.paid_total) as paid')
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('revenue')
            ->limit(8)
            ->get();

        $colors = [
            '#0ea5e9','#10b981','#f59e0b','#6366f1',
            '#f97316','#ec4899','#14b8a6','#8b5cf6',
        ];

        return [
            'datasets' => [
                [
                    'label'           => "Revenue ({$currency})",
                    'data'            => $rows->pluck('revenue')->map(fn ($v) => round((float)$v, 2))->all(),
                    'backgroundColor' => array_slice($colors, 0, $rows->count()),
                    'borderRadius'    => 6,
                ],
                [
                    'label'           => "Paid ({$currency})",
                    'data'            => $rows->pluck('paid')->map(fn ($v) => round((float)$v, 2))->all(),
                    'backgroundColor' => array_map(fn ($c) => $c.'55', array_slice($colors, 0, $rows->count())),
                    'borderRadius'    => 6,
                ],
            ],
            'labels' => $rows->pluck('customer_name')->all(),
        ];
    }

    protected function getType(): string { return 'bar'; }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'scales'    => ['x' => ['beginAtZero' => true]],
            'plugins'   => ['legend' => ['display' => true]],
        ];
    }
}
