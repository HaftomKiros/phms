<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DailyOrdersChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 3;
    protected string $color = 'warning';
    protected ?string $heading = 'Daily Orders — Last 30 Days';
    protected ?string $description = 'Number of new orders per day';

    protected function getData(): array
    {
        $pid = $this->pressId();

        return Cache::remember("widget.daily_orders.{$pid}", 60, function () use ($pid) {

            // 1 query for 30 days (instead of 60 separate queries)
            $rows = DB::select("
                SELECT DATE(created_at) AS day, COUNT(*) AS cnt, SUM(total) AS revenue
                FROM orders
                WHERE printing_press_id = ?
                  AND created_at >= ?
                  AND deleted_at IS NULL
                GROUP BY day
            ", [$pid, now()->subDays(29)->startOfDay()->toDateTimeString()]);

            $map = collect($rows)->keyBy('day');

            $labels = [];
            $counts = [];
            $amounts = [];

            for ($i = 29; $i >= 0; $i--) {
                $day      = now()->subDays($i)->toDateString();
                $labels[] = now()->subDays($i)->format('d M');
                $row      = $map->get($day);
                $counts[]  = $row ? (int) $row->cnt     : 0;
                $amounts[] = $row ? round((float) $row->revenue, 2) : 0;
            }

            return [
                'datasets' => [
                    ['label' => 'Orders (count)', 'data' => $counts,
                     'backgroundColor' => 'rgba(245,158,11,.7)', 'borderColor' => '#f59e0b',
                     'borderRadius' => 6, 'yAxisID' => 'y'],
                    ['label' => 'Revenue (ETB)', 'data' => $amounts, 'type' => 'line',
                     'borderColor' => '#f97316', 'backgroundColor' => 'rgba(249,115,22,.08)',
                     'fill' => true, 'tension' => 0.4, 'yAxisID' => 'y1', 'pointRadius' => 3],
                ],
                'labels' => $labels,
            ];
        });
    }

    protected function getType(): string { return 'bar'; }
    protected function getOptions(): array {
        return [
            'scales' => [
                'y'  => ['beginAtZero' => true, 'position' => 'left',  'title' => ['display' => true, 'text' => 'Orders']],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'Revenue (ETB)']],
            ],
            'plugins' => ['legend' => ['display' => true]],
        ];
    }
}
