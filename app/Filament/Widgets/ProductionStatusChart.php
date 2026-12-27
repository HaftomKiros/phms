<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\ProductionJob;
use Filament\Widgets\ChartWidget;

class ProductionStatusChart extends ChartWidget
{
    use ScopedToPress;

    protected static ?int $sort = 6;
    protected string $color = 'warning';
    protected ?string $heading = 'Production Job Status';
    protected ?string $description = 'Current breakdown of all jobs by status';

    protected function getData(): array
    {
        $pid = $this->pressId();

        $statuses = ['pending','scheduled','in_progress','on_hold','completed','cancelled'];
        $labels   = ['Pending','Scheduled','In Progress','On Hold','Completed','Cancelled'];
        $colors   = ['#94a3b8','#38bdf8','#f59e0b','#f97316','#10b981','#ef4444'];

        $counts = [];
        foreach ($statuses as $s) {
            $counts[] = (int) ProductionJob::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->where('status', $s)
                ->count();
        }

        return [
            'datasets' => [[
                'data'            => $counts,
                'backgroundColor' => $colors,
                'borderWidth'     => 2,
                'borderColor'     => '#fff',
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string { return 'pie'; }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => true, 'position' => 'right'],
            ],
        ];
    }
}
