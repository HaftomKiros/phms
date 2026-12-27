<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\InventoryItem;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

/**
 * Traceable stock ledger (SRS sections 10 & 8.3).
 *
 * Stock balances only ever change through movements; posted movements are
 * corrected by reversal, never edited or deleted. Negative stock is blocked
 * by default. Consumption and wastage post cost using weighted-average cost.
 */
class StockService
{
    public const TYPES = ['opening', 'receipt', 'issue', 'consumption', 'return', 'transfer', 'adjustment', 'wastage', 'supplier_return'];

    public static function postMovement(
        InventoryItem $item,
        string $type,
        float $quantity,
        ?Warehouse $from = null,
        ?Warehouse $to = null,
        float $unitCost = 0,
        $source = null,
        string $note = null,
    ): StockMovement {
        if (! in_array($type, self::TYPES, true)) {
            throw new \InvalidArgumentException("Unsupported movement type {$type}.");
        }
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive.');
        }

        return DB::transaction(function () use ($item, $type, $quantity, $from, $to, $unitCost, $source, $note) {
            // lock balances for both legs
            $balances = collect([$from, $to])->filter()
                ->keyBy(fn ($w) => $w->id)
                ->map(fn ($w) => static::lockedBalance($item, $w));

            $item->lockForUpdate()->findOrFail($item->id);

            // receipt / opening increase stock and recompute weighted average cost
            if (in_array($type, ['receipt', 'opening', 'adjustment'], true) && $to) {
                if ($unitCost > 0) {
                    $b = $balances[$to->id];
                    $oldQty = (float) $b->quantity;
                    $oldAvg = (float) $item->average_cost;
                    $newQty = $oldQty + $quantity;
                    $item->average_cost = $newQty > 0
                        ? round((($oldQty * $oldAvg) + ($quantity * $unitCost)) / $newQty, 4)
                        : $unitCost;
                    $item->save();
                }
            }

            // valuation cost defaults to weighted average
            $cost = $unitCost > 0 ? $unitCost : (float) $item->average_cost;

            switch ($type) {
                case 'opening':
                case 'receipt':
                case 'return':
                case 'adjustment':
                    static::apply($balances[$to->id], +$quantity);
                    break;
                case 'issue':
                case 'consumption':
                case 'wastage':
                case 'supplier_return':
                    static::apply($balances[$from->id], -$quantity);
                    break;
                case 'transfer':
                    static::apply($balances[$from->id], -$quantity);
                    static::apply($balances[$to->id], +$quantity);
                    break;
            }

            $movement = StockMovement::create([
                'inventory_item_id' => $item->id,
                'from_warehouse_id' => $from?->id,
                'to_warehouse_id' => $to?->id,
                'type' => $type,
                'quantity' => $quantity,
                'unit' => $item->base_unit,
                'unit_cost' => $cost,
                'total_cost' => round($cost * $quantity, 2),
                'note' => $note,
                'user_id' => auth()->id(),
                'source_type' => $source ? $source::class : null,
                'source_id' => $source?->id,
            ]);

            AuditLog::record('stock.'.$type, $movement, null, [
                'item' => $item->sku, 'qty' => $quantity, 'cost' => $cost, 'warehouses' => [$from?->name, $to?->name],
            ]);

            return $movement;
        });
    }

    protected static function lockedBalance(InventoryItem $item, Warehouse $warehouse): StockBalance
    {
        $pressId = $item->printing_press_id;

        $balance = StockBalance::withoutGlobalScopes()
            ->where('inventory_item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->lockForUpdate()
            ->first();

        if (! $balance) {
            $balance = StockBalance::withoutGlobalScopes()->create([
                'printing_press_id' => $pressId,
                'inventory_item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 0,
            ]);
            $balance = StockBalance::withoutGlobalScopes()
                ->where('inventory_item_id', $item->id)
                ->where('warehouse_id', $warehouse->id)
                ->lockForUpdate()
                ->first();
        }

        return $balance;
    }

    protected static function apply(StockBalance $balance, float $delta): void
    {
        $balance->refresh();
        $new = (float) $balance->quantity + $delta;
        if ($new < -0.00001) {
            throw new \RuntimeException('Negative stock is not allowed for '.$balance->inventoryItem?->sku.' in '.$balance->warehouse?->name.'.');
        }
        $balance->quantity = $new;
        $balance->save();
    }
}
