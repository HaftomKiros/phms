<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\OrderItem;
use App\Models\Service;
use Filament\Widgets\ChartWidget;

class ServiceBreakdownChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 5;
    protected string $color = 'info';
    protected ?string $heading = 'Revenue by Service';
    protected ?string $description = 'Top services by total revenue (all time)';

    protected function getData(): array
    {
        $pid = $this->pressId();

        // Get top 8 services by revenue for this press
        $rows = OrderItem::withoutGlobalScopes()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('services', 'services.id', '=', 'order_items.service_id')
            ->where('orders.printing_press_id', $pid)
            ->selectRaw('services.name as service_name, SUM(order_items.total) as total_revenue')
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total_revenue')
            ->limit(8)
            ->get();

        $colors = [
            '#0ea5e9','#10b981','#f59e0b','#f97316',
            '#6366f1','#ec4899','#14b8a6','#8b5cf6',
        ];

        return [
            'datasets' => [[
                'data'            => $rows->pluck('total_revenue')->map(fn ($v) => round((float)$v, 2))->all(),
                'backgroundColor' => array_slice($colors, 0, $rows->count()),
                'borderWidth'     => 2,
                'borderColor'     => '#fff',
            ]],
            'labels' => $rows->pluck('service_name')->all(),
        ];
    }

    protected function getType(): string { return 'doughnut'; }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => true, 'position' => 'right'],
            ],
            'cutout' => '65%',
        ];
    }
}
