<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\Order;
use App\Models\Quotation;
use Filament\Widgets\ChartWidget;

class OrderStatusFunnel extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 9;
    protected string $color = 'info';
    protected ?string $heading = 'Sales Pipeline — This Month';
    protected ?string $description = 'Quotations → Orders → Completed → Paid';

    protected function getData(): array
    {
        $pid = $this->pressId();
        $y   = now()->year;
        $m   = now()->month;

        $scope = fn ($model) => $model::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->whereYear('created_at', $y)
            ->whereMonth('created_at', $m);

        $quotations = $scope(Quotation::class)->count();
        $orders     = $scope(Order::class)->count();
        $completed  = $scope(Order::class)->where('status', 'completed')->count();
        $paid       = $scope(Order::class)->where('paid_total', '>', 0)->count();

        return [
            'datasets' => [[
                'data'            => [$quotations, $orders, $completed, $paid],
                'backgroundColor' => ['#38bdf8','#0ea5e9','#10b981','#059669'],
                'borderRadius'    => 6,
                'borderSkipped'   => false,
            ]],
            'labels' => ['Quotations', 'Orders', 'Completed', 'Paid'],
        ];
    }

    protected function getType(): string { return 'bar'; }

    protected function getOptions(): array
    {
        return [
            'scales'  => ['y' => ['beginAtZero' => true]],
            'plugins' => [
                'legend' => ['display' => false],
                'tooltip' => ['mode' => 'index'],
            ],
        ];
    }
}
