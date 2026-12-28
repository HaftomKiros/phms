<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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

        return Cache::remember("widget.order_funnel.{$pid}.{$y}.{$m}", 60, function () use ($pid, $y, $m) {

            // 1 query instead of 4 (all 4 counts in one CASE statement)
            $row = DB::selectOne("
                SELECT
                    COUNT(*) AS total_orders,
                    SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed,
                    SUM(CASE WHEN paid_total > 0     THEN 1 ELSE 0 END) AS paid
                FROM orders
                WHERE printing_press_id = ?
                  AND YEAR(created_at) = ?
                  AND MONTH(created_at) = ?
                  AND deleted_at IS NULL
            ", [$pid, $y, $m]);

            $quotations = DB::selectOne("
                SELECT COUNT(*) AS cnt FROM quotations
                WHERE printing_press_id = ?
                  AND YEAR(created_at) = ?
                  AND MONTH(created_at) = ?
            ", [$pid, $y, $m])->cnt ?? 0;

            return [
                'datasets' => [[
                    'data'            => [$quotations, $row->total_orders ?? 0, $row->completed ?? 0, $row->paid ?? 0],
                    'backgroundColor' => ['#38bdf8','#0ea5e9','#10b981','#059669'],
                    'borderRadius'    => 6,
                    'borderSkipped'   => false,
                ]],
                'labels' => ['Quotations', 'Orders', 'Completed', 'Paid'],
            ];
        });
    }

    protected function getType(): string { return 'bar'; }
    protected function getOptions(): array {
        return ['scales' => ['y' => ['beginAtZero' => true]],
                'plugins' => ['legend' => ['display' => false], 'tooltip' => ['mode' => 'index']]];
    }
}
