<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function reversalOf()
    {
        return $this->belongsTo(static::class, 'reversal_of');
    }

    /** Reverse a posted movement instead of editing it (SRS 10.4, 8.3). */
    public function reverse(): self
    {
        $reverse = \App\Services\StockService::postMovement(
            item: $this->item,
            type: $this->from_warehouse_id ? match ($this->type) {
                'consumption', 'wastage', 'issue', 'supplier_return' => 'return',
                default => 'receipt',
            } : match ($this->type) {
                'receipt', 'opening', 'return' => 'issue',
                default => 'adjustment',
            },
            quantity: (float) $this->quantity,
            from: $this->from_warehouse_id ? $this->fromWarehouse : null,
            to: $this->to_warehouse_id ? $this->toWarehouse : null,
            unitCost: 0,
            source: $this,
            note: 'Reversal of movement #'.$this->id,
        );
        $reverse->update(['reversal_of' => $this->id]);

        return $reverse;
    }
}
