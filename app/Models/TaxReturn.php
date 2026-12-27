<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class TaxReturn extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];
    protected $casts = ['due_date' => 'date', 'filed_date' => 'date', 'paid_date' => 'date'];
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function isOverdue(): bool {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'paid';
    }
}
