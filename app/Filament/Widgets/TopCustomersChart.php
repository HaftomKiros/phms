<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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

        return Cache::remember("widget.top_customers.{$pid}", 300, function () use ($pid, $currency) {

            $rows = DB::select("
                SELECT c.name AS customer_name,
                       SUM(o.total)      AS revenue,
                       SUM(o.paid_total) AS paid
                FROM orders o
                JOIN customers c ON c.id = o.customer_id
                WHERE o.printing_press_id = ?
                  AND o.deleted_at IS NULL
                GROUP BY c.id, c.name
                ORDER BY revenue DESC
                LIMIT 8
            ", [$pid]);

            $colors = ['#0ea5e9','#10b981','#f59e0b','#6366f1','#f97316','#ec4899','#14b8a6','#8b5cf6'];
            $n = count($rows);

            return [
                'datasets' => [
                    ['label' => "Revenue ({$currency})",
                     'data' => array_map(fn($r) => round((float)$r->revenue, 2), $rows),
                     'backgroundColor' => array_slice($colors, 0, $n), 'borderRadius' => 6],
                    ['label' => "Paid ({$currency})",
                     'data' => array_map(fn($r) => round((float)$r->paid, 2), $rows),
                     'backgroundColor' => array_map(fn($c) => $c.'55', array_slice($colors, 0, $n)), 'borderRadius' => 6],
                ],
                'labels' => array_map(fn($r) => $r->customer_name, $rows),
            ];
        });
    }

    protected function getType(): string { return 'bar'; }
    protected function getOptions(): array {
        return ['indexAxis' => 'y', 'scales' => ['x' => ['beginAtZero' => true]],
                'plugins' => ['legend' => ['display' => true]]];
    }
}
