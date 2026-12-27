<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesInvoice extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function items()
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    /** Issue an invoice from a confirmed order, copying snapshots (SRS 12, 16). */
    public static function issueFor(Order $order): self
    {
        if ($order->invoices()->exists()) {
            throw new \RuntimeException('Order already has an invoice.');
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
            $invoice = static::create([
                'order_id' => $order->id,
                'number' => \App\Services\NumberSequenceService::next('invoice', 'INV-'),
                'status' => 'unpaid',
                'subtotal' => $order->subtotal,
                'discount_total' => $order->discount_total,
                'tax_total' => $order->tax_total,
                'total' => $order->total,
                'issued_on' => now()->toDateString(),
                'due_on' => $order->due_date,
            ]);

            foreach ($order->items as $item) {
                SalesInvoiceItem::create([
                    'sales_invoice_id' => $invoice->id,
                    'order_item_id' => $item->id,
                    'description' => $item->service?->name ?? 'Service',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);
            }

            AuditLog::record('invoice.issued', $invoice, null, ['order' => $order->number, 'total' => $invoice->total]);

            // Auto-post output VAT if press is VAT registered
            \App\Services\EthiopianTaxService::postOutputVat($invoice);

            return $invoice;
        });
    }

    public function recordPayment(CustomerPayment $payment): void
    {
        $this->increment('paid_total', $payment->amount);
        $this->update([
            'status' => $this->fresh()->paid_total >= $this->total ? 'paid' : 'partially_paid',
        ]);
        $this->order->applyPayment($payment->amount);
    }
}
