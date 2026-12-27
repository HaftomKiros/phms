<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\CustomerPayment;
use App\Models\Order;
use App\Support\TenantContext;
use Filament\Widgets\ChartWidget;

class MonthlySalesChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 2;
    protected string $color = 'info';
    protected ?string $heading = 'Monthly Revenue vs Payments Received';
    protected ?string $description = 'Last 12 months — invoiced vs actually collected';
    public ?string $filter = 'revenue';

    protected function getFilters(): ?array
    {
        return [
            'revenue'  => 'Revenue (invoiced)',
            'payments' => 'Payments collected',
            'both'     => 'Both',
        ];
    }

    protected function getData(): array
    {
        $pid      = $this->pressId();
        $currency = TenantContext::currency();

        $labels   = [];
        $revenue  = [];
        $payments = [];

        for ($i = 11; $i >= 0; $i--) {
            $month  = now()->subMonths($i);
            $labels[] = $month->format('M Y');

            $rev = (float) Order::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereYear('created_at',  $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total');

            $paid = (float) CustomerPayment::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereYear('created_at',  $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount');

            $revenue[]  = round($rev, 2);
            $payments[] = round($paid, 2);
        }

        $datasets = [];
        if (in_array($this->filter, ['revenue', 'both', null])) {
            $datasets[] = [
                'label'           => "Revenue ({$currency})",
                'data'            => $revenue,
                'backgroundColor' => 'rgba(14,165,233,.15)',
                'borderColor'     => '#0ea5e9',
                'fill'            => true,
                'tension'         => 0.4,
                'pointRadius'     => 4,
            ];
        }
        if (in_array($this->filter, ['payments', 'both'])) {
            $datasets[] = [
                'label'           => "Collected ({$currency})",
                'data'            => $payments,
                'backgroundColor' => 'rgba(16,185,129,.12)',
                'borderColor'     => '#10b981',
                'fill'            => true,
                'tension'         => 0.4,
                'pointRadius'     => 4,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels'   => $labels,
        ];
    }

    protected function getType(): string { return 'line'; }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['beginAtZero' => true],
            ],
            'plugins' => [
                'legend' => ['display' => true],
                'tooltip' => ['mode' => 'index', 'intersect' => false],
            ],
        ];
    }
}
