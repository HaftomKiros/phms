<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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

        return Cache::remember("widget.production_status.{$pid}", 60, function () use ($pid) {

            // 1 query instead of 6 separate counts
            $rows = DB::select("
                SELECT status, COUNT(*) AS cnt
                FROM production_jobs
                WHERE printing_press_id = ?
                GROUP BY status
            ", [$pid]);

            $map = collect($rows)->pluck('cnt', 'status')->all();

            $statuses = ['pending','scheduled','in_progress','on_hold','completed','cancelled'];
            $labels   = ['Pending','Scheduled','In Progress','On Hold','Completed','Cancelled'];
            $colors   = ['#94a3b8','#38bdf8','#f59e0b','#f97316','#10b981','#ef4444'];

            return [
                'datasets' => [[
                    'data'            => array_map(fn($s) => (int)($map[$s] ?? 0), $statuses),
                    'backgroundColor' => $colors,
                    'borderWidth'     => 2,
                    'borderColor'     => '#fff',
                ]],
                'labels' => $labels,
            ];
        });
    }

    protected function getType(): string { return 'pie'; }
    protected function getOptions(): array {
        return ['plugins' => ['legend' => ['display' => true, 'position' => 'right']]];
    }
}
