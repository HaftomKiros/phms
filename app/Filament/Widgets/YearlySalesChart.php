<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\Order;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;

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

        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

        $thisYearData = [];
        $lastYearData = [];

        for ($m = 1; $m <= 12; $m++) {
            $thisYearData[] = round((float) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereYear('created_at', $thisYear)
                ->whereMonth('created_at', $m)
                ->sum('total'), 2);

            $lastYearData[] = round((float) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereYear('created_at', $lastYear)
                ->whereMonth('created_at', $m)
                ->sum('total'), 2);
        }

        return [
            'datasets' => [
                [
                    'label'           => "{$thisYear} ({$currency})",
                    'data'            => $thisYearData,
                    'backgroundColor' => 'rgba(16,185,129,.7)',
                    'borderColor'     => '#10b981',
                    'borderRadius'    => 6,
                ],
                [
                    'label'           => "{$lastYear} ({$currency})",
                    'data'            => $lastYearData,
                    'backgroundColor' => 'rgba(148,163,184,.5)',
                    'borderColor'     => '#94a3b8',
                    'borderRadius'    => 6,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string { return 'bar'; }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => ['stacked' => false],
                'y' => ['beginAtZero' => true],
            ],
            'plugins' => [
                'legend'  => ['display' => true],
                'tooltip' => ['mode' => 'index', 'intersect' => false],
            ],
        ];
    }
}
