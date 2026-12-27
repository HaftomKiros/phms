<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use BelongsToPress, HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = ['expires_at' => 'date', 'active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(InventoryCategory::class, 'inventory_category_id');
    }

    public function balances()
    {
        return $this->hasMany(StockBalance::class);
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockOnHand(): float
    {
        return (float) $this->balances()->sum('quantity');
    }

    public function isLow(): bool
    {
        return $this->stockOnHand() <= (float) $this->reorder_level;
    }
}
