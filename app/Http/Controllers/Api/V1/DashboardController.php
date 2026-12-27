<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Customer;
use App\Models\DesignTask;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\ProductionJob;
use App\Models\WastageRecord;
use App\Support\TenantContext;

class DashboardController
{
    public function __invoke()
    {
        $pid  = TenantContext::id();
        $role = TenantContext::membership()?->role;

        // Every query explicitly scoped — never rely on the global scope alone
        $s = fn ($model) => $model::withoutGlobalScope('press')
            ->where('printing_press_id', $pid);

        $openOrders   = $s(Order::class)->whereIn('status', ['confirmed', 'in_production', 'partially_delivered'])->count();
        $dueJobs      = $s(ProductionJob::class)->where('status', '!=', 'completed')->where('status', '!=', 'cancelled')->count();
        $designPending= $s(DesignTask::class)->whereIn('status', ['waiting', 'assigned', 'in_design', 'customer_review', 'revision_requested'])->count();
        $customers    = $s(Customer::class)->count();
        $wastageCost  = (float) $s(WastageRecord::class)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('wastage_cost');

        $lowStock = InventoryItem::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->withSum('balances', 'quantity')
            ->get()
            ->filter(fn ($i) => (float) ($i->balances_sum_quantity ?? 0) <= (float) $i->reorder_level)
            ->count();

        return response()->json([
            'data' => [
                'role'                 => $role,
                'press'                => TenantContext::press()?->only(['id', 'name', 'slug', 'currency']),
                'open_orders'          => $openOrders,
                'due_jobs'             => $dueJobs,
                'pending_design_tasks' => $designPending,
                'customers'            => $customers,
                'low_stock_items'      => $lowStock,
                'wastage_cost_month'   => $wastageCost,
            ],
        ]);
    }
}
