<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class DailyOrdersChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 3;
    protected string $color = 'warning';
    protected ?string $heading = 'Daily Orders — Last 30 Days';
    protected ?string $description = 'Number of new orders per day';

    protected function getData(): array
    {
        $pid    = $this->pressId();
        $labels = [];
        $counts = [];
        $amounts = [];

        for ($i = 29; $i >= 0; $i--) {
            $day      = now()->subDays($i);
            $labels[] = $day->format('d M');

            $counts[] = (int) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereDate('created_at', $day->toDateString())
                ->count();

            $amounts[] = round((float) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereDate('created_at', $day->toDateString())
                ->sum('total'), 2);
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Orders (count)',
                    'data'            => $counts,
                    'backgroundColor' => 'rgba(245,158,11,.7)',
                    'borderColor'     => '#f59e0b',
                    'borderRadius'    => 6,
                    'yAxisID'         => 'y',
                ],
                [
                    'label'           => 'Revenue (ETB)',
                    'data'            => $amounts,
                    'type'            => 'line',
                    'borderColor'     => '#f97316',
                    'backgroundColor' => 'rgba(249,115,22,.08)',
                    'fill'            => true,
                    'tension'         => 0.4,
                    'yAxisID'         => 'y1',
                    'pointRadius'     => 3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string { return 'bar'; }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y'  => ['beginAtZero' => true, 'position' => 'left',  'title' => ['display' => true, 'text' => 'Orders']],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'Revenue (ETB)']],
            ],
            'plugins' => ['legend' => ['display' => true]],
        ];
    }
}
