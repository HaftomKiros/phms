<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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

        return Cache::remember("widget.service_breakdown.{$pid}", 300, function () use ($pid) {

            $rows = DB::select("
                SELECT s.name AS service_name, SUM(oi.total) AS total_revenue
                FROM order_items oi
                JOIN orders o  ON o.id  = oi.order_id
                JOIN services s ON s.id = oi.service_id
                WHERE o.printing_press_id = ?
                  AND o.deleted_at IS NULL
                GROUP BY s.id, s.name
                ORDER BY total_revenue DESC
                LIMIT 8
            ", [$pid]);

            $colors = ['#0ea5e9','#10b981','#f59e0b','#f97316','#6366f1','#ec4899','#14b8a6','#8b5cf6'];
            $n = count($rows);

            return [
                'datasets' => [[
                    'data'            => array_map(fn($r) => round((float)$r->total_revenue, 2), $rows),
                    'backgroundColor' => array_slice($colors, 0, $n),
                    'borderWidth'     => 2,
                    'borderColor'     => '#fff',
                ]],
                'labels' => array_map(fn($r) => $r->service_name, $rows),
            ];
        });
    }

    protected function getType(): string { return 'doughnut'; }
    protected function getOptions(): array {
        return ['plugins' => ['legend' => ['display' => true, 'position' => 'right']], 'cutout' => '65%'];
    }
}
