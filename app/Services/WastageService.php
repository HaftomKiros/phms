<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\InventoryItem;
use App\Models\ProductionJob;
use App\Models\ProductionStage;
use App\Models\WastageRecord;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class WastageService
{
    /**
     * Record production wastage (SRS section 8).
     * Posts a wastage stock movement when a material is referenced, keeps cost
     * separate from normal consumption, and supports approvals.
     */
    public static function record(
        ProductionJob $job,
        float $wastedQuantity,
        string $unit,
        string $category = 'abnormal',
        ?ProductionStage $stage = null,
        ?InventoryItem $item = null,
        ?Warehouse $warehouse = null,
        ?string $reasonCode = null,
        ?string $notes = null,
        float $expectedWastage = 0,
    ): WastageRecord {
        return DB::transaction(function () use ($job, $wastedQuantity, $unit, $category, $stage, $item, $warehouse, $reasonCode, $notes, $expectedWastage) {
            $cost = $item ? (float) $item->average_cost : 0.0;

            $record = WastageRecord::create([
                'production_job_id' => $job->id,
                'production_stage_id' => $stage?->id,
                'inventory_item_id' => $item?->id,
                'reason_code' => $reasonCode,
                'expected_wastage_quantity' => $expectedWastage,
                'wasted_quantity' => $wastedQuantity,
                'unit' => $unit,
                'unit_cost' => $cost,
                'wastage_cost' => round($cost * $wastedQuantity, 2),
                'category' => $category,
                'recorded_by' => auth()->id(),
                'notes' => $notes,
            ]);

            if ($item && $warehouse) {
                StockService::postMovement(
                    item: $item,
                    type: 'wastage',
                    quantity: $wastedQuantity,
                    from: $warehouse,
                    unitCost: $cost,
                    source: $record,
                    note: 'Wastage for job '.$job->number,
                );
            }

            AuditLog::record('wastage.recorded', $record, null, [
                'job' => $job->id, 'qty' => $wastedQuantity, 'cost' => $record->wastage_cost,
            ]);

            return $record;
        });
    }

    /** Default report formula: waste ÷ total material input × 100. */
    public static function wastagePercent(float $wasted, float $materialInput): ?float
    {
        if ($materialInput <= 0) {
            return null;
        }

        return round($wasted / $materialInput * 100, 2);
    }

    /**
     * Reconcile: issued = consumption + wastage + returned + unreconciled.
     */
    public static function reconciliation(ProductionJob $job): array
    {
        $issued = (float) $job->materialMovements()->where('type', 'issue')->sum('quantity');
        $consumed = (float) $job->materialMovements()->where('type', 'consumption')->sum('quantity');
        $wasted = (float) $job->wastageRecords()->sum('wasted_quantity');
        $returned = (float) $job->materialMovements()->where('type', 'return')->sum('quantity');

        return [
            'issued' => $issued,
            'consumed' => $consumed,
            'wasted' => $wasted,
            'returned' => $returned,
            'unreconciled' => round($issued - $consumed - $wasted - $returned, 4),
            'wastage_percent' => static::wastagePercent($wasted, $issued),
        ];
    }
}
