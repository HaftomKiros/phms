<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTicket extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public static function createFor(OrderItem $item): self
    {
        return static::create([
            'order_item_id' => $item->id,
            'number' => \App\Services\NumberSequenceService::next('ticket', 'TKT-'),
            'status' => 'open',
            'due_date' => $item->order->due_date,
            'instructions' => trim(($item->specification['instructions'] ?? '').PHP_EOL.($item->order->notes ?? '')),
        ]);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
