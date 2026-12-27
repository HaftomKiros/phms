<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopedToPress;
use App\Models\Customer;
use App\Models\DesignTask;
use App\Models\Order;
use App\Models\ProductionJob;
use App\Models\WastageRecord;
use App\Support\TenantContext;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PressDashboardStats extends BaseWidget
{
    use ScopedToPress;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pid      = $this->pressId();
        $currency = TenantContext::currency();

        if (! $pid) {
            return [
                BaseWidget\Stat::make('—', '—')->description('Sign in to a press to see your stats'),
            ];
        }

        // Cache for 60s — eliminates repeated DB hits on every Livewire poll/render
        $data = Cache::remember("dashboard_stats.{$pid}", 60, function () use ($pid) {
            // Single raw query for counts — far faster than 10+ separate Eloquent queries
            $counts = DB::selectOne("
                SELECT
                    SUM(CASE WHEN model='order' AND status IN ('confirmed','in_production','partially_delivered') THEN 1 ELSE 0 END) AS open_orders,
                    SUM(CASE WHEN model='job'   AND status='in_progress'  THEN 1 ELSE 0 END) AS jobs_active,
                    SUM(CASE WHEN model='job'   AND status='pending'      THEN 1 ELSE 0 END) AS jobs_pending,
                    SUM(CASE WHEN model='customer'                        THEN 1 ELSE 0 END) AS customers,
                    SUM(CASE WHEN model='customer' AND MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW()) THEN 1 ELSE 0 END) AS new_customers
                FROM (
                    SELECT 'order'    AS model, status, created_at FROM orders    WHERE printing_press_id=? AND deleted_at IS NULL
                    UNION ALL
                    SELECT 'job',              status, created_at FROM production_jobs WHERE printing_press_id=?
                    UNION ALL
                    SELECT 'customer',         'x',   created_at FROM customers   WHERE printing_press_id=? AND deleted_at IS NULL
                ) t
            ", [$pid, $pid, $pid]);

            $designPending = DesignTask::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereIn('status', ['waiting','assigned','in_design','customer_review','revision_requested'])
                ->count();

            // Revenue aggregates — two months in one query
            $revenue = DB::selectOne("
                SELECT
                    SUM(CASE WHEN MONTH(created_at)=MONTH(NOW())       AND YEAR(created_at)=YEAR(NOW())       THEN total ELSE 0 END) AS this_month,
                    SUM(CASE WHEN MONTH(created_at)=MONTH(NOW()-INTERVAL 1 MONTH) AND YEAR(created_at)=YEAR(NOW()-INTERVAL 1 MONTH) THEN total ELSE 0 END) AS prev_month,
                    SUM(total) AS total_billed,
                    SUM(paid_total) AS total_paid
                FROM orders
                WHERE printing_press_id=? AND deleted_at IS NULL
            ", [$pid]);

            $wastage = (float) WastageRecord::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at',  now()->year)
                ->sum('wastage_cost');

            $overdueJobs = ProductionJob::withoutGlobalScope('press')
                ->where('printing_press_id', $pid)
                ->whereNotIn('status', ['completed','cancelled'])
                ->whereHas('orderItem.order', fn ($q) => $q->whereNotNull('due_date')->where('due_date', '<', now()->toDateString()))
                ->count();

            $sparkOrders = collect(range(6, 0))->map(fn ($d) =>
                Order::withoutGlobalScope('press')
                    ->where('printing_press_id', $pid)
                    ->whereDate('created_at', now()->subDays($d)->toDateString())
                    ->count()
            )->all();

            $monthRevenue  = (float) ($revenue->this_month ?? 0);
            $prevRevenue   = (float) ($revenue->prev_month ?? 0);
            $revenueChange = $prevRevenue > 0 ? round((($monthRevenue - $prevRevenue) / $prevRevenue) * 100, 1) : 0;
            $receivables   = max(0, (float)($revenue->total_billed ?? 0) - (float)($revenue->total_paid ?? 0));

            return [
                'openOrders'    => (int) ($counts->open_orders  ?? 0),
                'jobsActive'    => (int) ($counts->jobs_active   ?? 0),
                'jobsPending'   => (int) ($counts->jobs_pending  ?? 0),
                'designPending' => $designPending,
                'customers'     => (int) ($counts->customers     ?? 0),
                'newCustomers'  => (int) ($counts->new_customers ?? 0),
                'monthRevenue'  => $monthRevenue,
                'revenueChange' => $revenueChange,
                'receivables'   => $receivables,
                'wastage'       => $wastage,
                'overdueJobs'   => $overdueJobs,
                'sparkOrders'   => $sparkOrders,
            ];
        });

        extract($data);

        return [
            BaseWidget\Stat::make('Open Orders', $openOrders)
                ->description($overdueJobs > 0 ? "⚠ {$overdueJobs} overdue" : 'All on schedule')
                ->color($overdueJobs > 0 ? 'danger' : ($openOrders > 0 ? 'warning' : 'success'))
                ->chart($sparkOrders),

            BaseWidget\Stat::make('Jobs in Production', $jobsActive)
                ->description("{$jobsPending} pending release")
                ->color($jobsActive > 0 ? 'info' : 'gray'),

            BaseWidget\Stat::make('Design Tasks Pending', $designPending)
                ->description('Waiting on designer / approval')
                ->color($designPending > 0 ? 'warning' : 'success'),

            BaseWidget\Stat::make('Customers', $customers)
                ->description("+{$newCustomers} this month")
                ->color('success'),

            BaseWidget\Stat::make('Revenue ('.now()->format('M').')', number_format($monthRevenue, 2).' '.$currency)
                ->description(($revenueChange >= 0 ? '↑' : '↓').' '.abs($revenueChange).'% vs last month')
                ->color($revenueChange >= 0 ? 'success' : 'danger'),

            BaseWidget\Stat::make('Receivables', number_format($receivables, 2).' '.$currency)
                ->description('Outstanding customer balances')
                ->color($receivables > 0 ? 'warning' : 'success'),

            BaseWidget\Stat::make('Wastage ('.now()->format('M').')', number_format($wastage, 2).' '.$currency)
                ->description('This month')
                ->color($wastage > 0 ? 'danger' : 'success'),
        ];
    }
}
