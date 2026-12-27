<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodsReceipt extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(GoodsReceiptItem::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /** Post a receipt with stock movements and weighted-average costing (SRS 11). */
    public function post(): self
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            foreach ($this->items as $line) {
                $poItem = $line->purchaseOrderItem;
                $poItem->increment('received_quantity', $line->received_quantity);

                StockService::postMovement(
                    item: $line->inventoryItem,
                    type: 'receipt',
                    quantity: (float) $line->received_quantity,
                    to: $this->warehouse,
                    unitCost: (float) $line->unit_cost,
                    source: $this,
                    note: 'Goods receipt '.$this->id,
                );
            }

            $this->purchaseOrder->update([
                'status' => $this->purchaseOrder->items()->whereColumn('received_quantity', '<', 'quantity')->exists()
                    ? 'partially_received'
                    : 'received',
            ]);

            return $this;
        });
    }
}
