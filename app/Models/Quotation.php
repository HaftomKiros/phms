<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }

    public function recalculate(): void
    {
        $this->subtotal = $this->items()->sum('total');
        $this->discount_total = (float) $this->items()->get()->sum(fn ($i) => $i->pricing_snapshot['discount_amount'] ?? 0);
        $this->tax_total = (float) $this->items()->get()->sum(fn ($i) => $i->pricing_snapshot['tax_amount'] ?? 0);
        $this->total = round((float) $this->items()->sum('total'), 2);
        $this->save();
    }

    /** Convert an accepted quotation into an order with snapshots preserved (SRS 7.4). */
    public function convertToOrder(): Order
    {
        if ($this->status === 'converted') {
            throw new \RuntimeException('Quotation is already converted.');
        }

        return \Illuminate\Support\Facades\DB::transaction(function () {
            $order = Order::create([
                'branch_id' => $this->branch_id,
                'quotation_id' => $this->id,
                'customer_id' => $this->customer_id,
                'number' => \App\Services\NumberSequenceService::next('order', 'ORD-'),
                'status' => 'confirmed',
                'subtotal' => $this->subtotal,
                'discount_total' => $this->discount_total,
                'tax_total' => $this->tax_total,
                'total' => $this->total,
                'created_by' => auth()->id(),
                'notes' => $this->notes,
            ]);

            foreach ($this->items as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $item->service_id,
                    'specification' => $item->specification,
                    'pricing_snapshot' => $item->pricing_snapshot,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                    'design_status' => $item->service->design_required ? 'waiting' : 'none',
                ]);

                $orderItem->createProductionJob();
            }

            $this->update(['status' => 'converted']);
            AuditLog::record('quotation.converted', $this, null, ['order' => $order->number]);

            return $order;
        });
    }
}
