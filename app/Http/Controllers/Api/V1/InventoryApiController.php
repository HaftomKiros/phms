<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\InventoryItem;
use App\Models\Warehouse;
use App\Services\StockService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class InventoryApiController
{
    private function pid(): int { return TenantContext::id() ?? abort(401); }

    /** Fetch an InventoryItem and assert it belongs to the current press */
    private function item(int $id): InventoryItem
    {
        $item = InventoryItem::withoutGlobalScope('press')
            ->where('printing_press_id', $this->pid())
            ->findOrFail($id);
        return $item;
    }

    /** Fetch a Warehouse and assert it belongs to the current press */
    private function warehouse(int $id): Warehouse
    {
        $wh = Warehouse::withoutGlobalScope('press')
            ->where('printing_press_id', $this->pid())
            ->findOrFail($id);
        return $wh;
    }

    public function items()
    {
        abort_unless(auth()->user()->can('inventory.view'), 403);

        return response()->json([
            'data' => InventoryItem::withoutGlobalScope('press')
                ->where('printing_press_id', $this->pid())
                ->withSum('balances', 'quantity')
                ->with('category:id,name')
                ->orderBy('sku')
                ->paginate(50),
        ]);
    }

    public function receipt(Request $request)
    {
        abort_unless(auth()->user()->can('purchasing.receive'), 403);

        $data = $request->validate([
            'inventory_item_id' => ['required', 'integer'],
            'warehouse_id'      => ['required', 'integer'],
            'quantity'          => ['required', 'numeric', 'gt:0'],
            'unit_cost'         => ['required', 'numeric', 'min:0'],
            'note'              => ['nullable', 'string'],
        ]);

        $movement = StockService::postMovement(
            item:      $this->item($data['inventory_item_id']),
            type:      'receipt',
            quantity:  (float) $data['quantity'],
            to:        $this->warehouse($data['warehouse_id']),
            unitCost:  (float) $data['unit_cost'],
            note:      $data['note'] ?? null,
        );

        return response()->json(['data' => $movement], 201);
    }

    public function issue(Request $request)
    {
        abort_unless(auth()->user()->can('inventory.adjust'), 403);

        $data = $request->validate([
            'inventory_item_id' => ['required', 'integer'],
            'warehouse_id'      => ['required', 'integer'],
            'quantity'          => ['required', 'numeric', 'gt:0'],
            'note'              => ['nullable', 'string'],
        ]);

        $movement = StockService::postMovement(
            item:     $this->item($data['inventory_item_id']),
            type:     'issue',
            quantity: (float) $data['quantity'],
            from:     $this->warehouse($data['warehouse_id']),
            note:     $data['note'] ?? null,
        );

        return response()->json(['data' => $movement], 201);
    }

    public function transfer(Request $request)
    {
        abort_unless(auth()->user()->can('inventory.transfer'), 403);

        $data = $request->validate([
            'inventory_item_id' => ['required', 'integer'],
            'from_warehouse_id' => ['required', 'integer'],
            'to_warehouse_id'   => ['required', 'integer', 'different:from_warehouse_id'],
            'quantity'          => ['required', 'numeric', 'gt:0'],
            'note'              => ['nullable', 'string'],
        ]);

        $movement = StockService::postMovement(
            item:     $this->item($data['inventory_item_id']),
            type:     'transfer',
            quantity: (float) $data['quantity'],
            from:     $this->warehouse($data['from_warehouse_id']),
            to:       $this->warehouse($data['to_warehouse_id']),
            note:     $data['note'] ?? null,
        );

        return response()->json(['data' => $movement], 201);
    }
}
