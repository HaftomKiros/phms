<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['expected_date' => 'date'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function goodsReceipts()
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    public function recalculate(): void
    {
        $this->total = (float) $this->items()->get()->sum(fn ($i) => $i->quantity * $i->unit_cost);
        $this->save();
    }
}
