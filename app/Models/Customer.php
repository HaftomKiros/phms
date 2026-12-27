<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use BelongsToPress, HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function contacts()
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    public function invoices()
    {
        return $this->hasManyThrough(SalesInvoice::class, Order::class);
    }

    public function totalInvoiced(): float
    {
        return (float) $this->orders()->sum('total');
    }

    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function balance(): float
    {
        return round($this->totalInvoiced() - $this->totalPaid(), 2);
    }
}
