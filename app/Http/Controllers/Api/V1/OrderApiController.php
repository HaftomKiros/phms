<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Order;
use App\Support\TenantContext;

class OrderApiController
{
    private function pid(): int { return TenantContext::id() ?? abort(401); }

    private function assertOwnership(Order $order): void
    {
        abort_unless((int) $order->printing_press_id === $this->pid(), 404);
    }

    public function index()
    {
        abort_unless(auth()->user()->can('orders.view'), 403);

        return response()->json([
            'data' => Order::withoutGlobalScope('press')
                ->where('printing_press_id', $this->pid())
                ->with('customer:id,name,phone')
                ->latest()->paginate(25),
        ]);
    }

    public function show(Order $order)
    {
        abort_unless(auth()->user()->can('orders.view'), 403);
        $this->assertOwnership($order);

        $order->load('items.service:id,name,code', 'deliveries', 'invoices', 'customer');

        return response()->json(['data' => $order]);
    }
}
