<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\WastageRecord;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;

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
        $labels   = [];
        $normal   = [];
        $abnormal = [];

        for ($i = 11; $i >= 0; $i--) {
            $month    = now()->subMonths($i);
            $labels[] = $month->format('M Y');

            $normal[] = round((float) WastageRecord::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->where('category', 'normal')
                ->whereYear('created_at',  $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('wastage_cost'), 2);

            $abnormal[] = round((float) WastageRecord::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->where('category', 'abnormal')
                ->whereYear('created_at',  $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('wastage_cost'), 2);
        }

        return [
            'datasets' => [
                [
                    'label'           => "Normal ({$currency})",
                    'data'            => $normal,
                    'backgroundColor' => 'rgba(245,158,11,.65)',
                    'borderColor'     => '#f59e0b',
                    'borderRadius'    => 5,
                ],
                [
                    'label'           => "Abnormal ({$currency})",
                    'data'            => $abnormal,
                    'backgroundColor' => 'rgba(239,68,68,.65)',
                    'borderColor'     => '#ef4444',
                    'borderRadius'    => 5,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string { return 'bar'; }

    protected function getOptions(): array
    {
        return [
            'scales'  => ['x' => ['stacked' => true], 'y' => ['stacked' => true, 'beginAtZero' => true]],
            'plugins' => ['legend' => ['display' => true]],
        ];
    }
}
