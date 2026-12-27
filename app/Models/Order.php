<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use BelongsToPress, HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = ['urgent' => 'boolean'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveries()
    {
        return $this->hasMany(JobDelivery::class);
    }

    public function invoices()
    {
        return $this->hasMany(SalesInvoice::class);
    }

    public function payments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    public function outstanding(): float
    {
        return round($this->total - $this->paid_total, 2);
    }

    public function applyPayment(float $amount): void
    {
        $this->increment('paid_total', $amount);
        $this->update([
            'status' => $this->paid_total >= $this->total ? 'completed' : $this->status,
        ]);
    }
}
