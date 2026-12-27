<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerPayment extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function invoice()
    {
        return $this->belongsTo(SalesInvoice::class, 'sales_invoice_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    /** Record a receipt, allocate to invoice/order and post a financial transaction (SRS 12, 16). */
    public static function record(
        Customer $customer,
        float $amount,
        string $method = 'cash',
        ?SalesInvoice $invoice = null,
        ?string $reference = null,
    ): self {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($customer, $amount, $method, $invoice, $reference) {
            $payment = static::create([
                'customer_id' => $customer->id,
                'sales_invoice_id' => $invoice?->id,
                'number' => \App\Services\NumberSequenceService::next('receipt', 'RCP-'),
                'amount' => $amount,
                'method' => $method,
                'reference' => $reference,
                'recorded_by' => auth()->id(),
            ]);

            if ($invoice) {
                PaymentAllocation::create([
                    'customer_payment_id' => $payment->id,
                    'sales_invoice_id' => $invoice->id,
                    'allocated_amount' => $amount,
                ]);
                $invoice->recordPayment($payment);
            }

            FinancialTransaction::create([
                'type' => 'receipt',
                'category' => 'customer_payment',
                'source_type' => $payment::class,
                'source_id' => $payment->id,
                'amount' => $amount,
                'reference' => $reference,
                'recorded_by' => auth()->id(),
            ]);

            AuditLog::record('payment.recorded', $payment, null, ['amount' => $amount, 'customer' => $customer->name]);

            return $payment;
        });
    }
}
