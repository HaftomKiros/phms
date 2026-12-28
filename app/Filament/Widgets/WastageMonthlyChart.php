<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class WastageMonthlyChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 7;
    protected string $color = 'danger';
    protected ?string $heading = 'Wastage Cost — Last 12 Months';
    protected ?string $description = 'Normal vs abnormal wastage cost per month';

    protected function getData(): array
    {
        $pid      = $this->pressId();
        $currency = TenantContext::currency();

        return Cache::remember("widget.wastage_monthly.{$pid}", 120, function () use ($pid, $currency) {

            // 1 query for all 12 months × 2 categories (instead of 24 queries)
            $rows = DB::select("
                SELECT DATE_FORMAT(created_at,'%Y-%m') AS ym,
                       category,
                       SUM(wastage_cost) AS cost
                FROM wastage_records
                WHERE printing_press_id = ?
                  AND created_at >= ?
                GROUP BY ym, category
            ", [$pid, now()->subMonths(11)->startOfMonth()->toDateTimeString()]);

            $map = [];
            foreach ($rows as $r) { $map[$r->ym][$r->category] = (float) $r->cost; }

            $labels   = [];
            $normal   = [];
            $abnormal = [];

            for ($i = 11; $i >= 0; $i--) {
                $month    = now()->subMonths($i);
                $ym       = $month->format('Y-m');
                $labels[] = $month->format('M Y');
                $normal[]   = round($map[$ym]['normal']   ?? 0, 2);
                $abnormal[] = round($map[$ym]['abnormal'] ?? 0, 2);
            }

            return [
                'datasets' => [
                    ['label' => "Normal ({$currency})",   'data' => $normal,
                     'backgroundColor' => 'rgba(245,158,11,.65)', 'borderColor' => '#f59e0b', 'borderRadius' => 5],
                    ['label' => "Abnormal ({$currency})", 'data' => $abnormal,
                     'backgroundColor' => 'rgba(239,68,68,.65)',  'borderColor' => '#ef4444', 'borderRadius' => 5],
                ],
                'labels' => $labels,
            ];
        });
    }

    protected function getType(): string { return 'bar'; }
    protected function getOptions(): array {
        return ['scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true, 'beginAtZero' => true]],
                'plugins' => ['legend' => ['display' => true]]];
    }
}
