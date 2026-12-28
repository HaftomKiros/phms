<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class YearlySalesChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 4;
    protected string $color = 'success';
    protected ?string $heading = 'Yearly Revenue Comparison';
    protected ?string $description = 'Monthly breakdown — this year vs last year';

    protected function getData(): array
    {
        $pid      = $this->pressId();
        $currency = TenantContext::currency();
        $thisYear = (int) now()->year;
        $lastYear = $thisYear - 1;

        return Cache::remember("widget.yearly_sales.{$pid}.{$thisYear}", 300, function () use ($pid, $currency, $thisYear, $lastYear) {

            // 1 query covers both years (instead of 24 separate queries)
            $rows = DB::select("
                SELECT YEAR(created_at) AS yr, MONTH(created_at) AS mn, SUM(total) AS total
                FROM orders
                WHERE printing_press_id = ?
                  AND YEAR(created_at) IN (?, ?)
                  AND deleted_at IS NULL
                GROUP BY yr, mn
            ", [$pid, $thisYear, $lastYear]);

            $map = [];
            foreach ($rows as $r) { $map[$r->yr][$r->mn] = (float) $r->total; }

            $thisYearData = [];
            $lastYearData = [];
            for ($m = 1; $m <= 12; $m++) {
                $thisYearData[] = round($map[$thisYear][$m] ?? 0, 2);
                $lastYearData[] = round($map[$lastYear][$m] ?? 0, 2);
            }

            return [
                'datasets' => [
                    ['label' => "{$thisYear} ({$currency})", 'data' => $thisYearData,
                     'backgroundColor' => 'rgba(16,185,129,.7)', 'borderColor' => '#10b981', 'borderRadius' => 6],
                    ['label' => "{$lastYear} ({$currency})", 'data' => $lastYearData,
                     'backgroundColor' => 'rgba(148,163,184,.5)', 'borderColor' => '#94a3b8', 'borderRadius' => 6],
                ],
                'labels' => ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            ];
        });
    }

    protected function getType(): string { return 'bar'; }
    protected function getOptions(): array {
        return ['scales' => ['x' => ['stacked' => false], 'y' => ['beginAtZero' => true]],
                'plugins' => ['legend' => ['display' => true], 'tooltip' => ['mode' => 'index', 'intersect' => false]]];
    }
}
