<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\PrintingPress;
use App\Models\PressMembership;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Platform-level dashboard stats for the Super Admin.
 * Shows cross-press aggregates — never shown to press users.
 */
class SuperAdminStats extends BaseWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected function getStats(): array
    {
        return Cache::remember('superadmin.stats', 60, function () {

            $pressStats = DB::selectOne("
                SELECT
                    COUNT(*) AS total,
                    SUM(status='active')    AS active,
                    SUM(status='pending')   AS pending,
                    SUM(status='suspended') AS suspended
                FROM printing_presses
            ");

            $totalUsers = DB::selectOne("
                SELECT COUNT(DISTINCT user_id) AS cnt FROM press_memberships
            ")->cnt ?? 0;

            $totalRevenue = (float) DB::selectOne("
                SELECT COALESCE(SUM(total),0) AS rev FROM orders WHERE deleted_at IS NULL
            ")->rev;

            $totalCustomers = (int) DB::selectOne("
                SELECT COUNT(*) AS cnt FROM customers WHERE deleted_at IS NULL
            ")->cnt;

            $totalOrders = (int) DB::selectOne("
                SELECT COUNT(*) AS cnt FROM orders WHERE deleted_at IS NULL
            ")->cnt;

            return [
                BaseWidget\Stat::make('Total Printing Presses', $pressStats->total ?? 0)
                    ->description(($pressStats->active ?? 0).' active · '.($pressStats->pending ?? 0).' pending · '.($pressStats->suspended ?? 0).' suspended')
                    ->color($pressStats->pending > 0 ? 'warning' : 'success'),

                BaseWidget\Stat::make('Staff Members (all presses)', $totalUsers)
                    ->description('Across all active presses')
                    ->color('info'),

                BaseWidget\Stat::make('Total Customers (all presses)', $totalCustomers)
                    ->description('Platform-wide registered customers')
                    ->color('success'),

                BaseWidget\Stat::make('Total Orders (all presses)', $totalOrders)
                    ->description('All confirmed orders across platform')
                    ->color('info'),

                BaseWidget\Stat::make('Platform Revenue (all presses)', number_format($totalRevenue, 2).' ETB')
                    ->description('Sum of all press order totals')
                    ->color('success'),

                BaseWidget\Stat::make('Pending Approvals', $pressStats->pending ?? 0)
                    ->description($pressStats->pending > 0 ? 'Presses waiting for approval' : 'All presses approved')
                    ->color($pressStats->pending > 0 ? 'danger' : 'success'),
            ];
        });
    }
}
