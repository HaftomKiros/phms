<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];
    protected $casts   = ['approved_at' => 'datetime', 'paid_at' => 'datetime'];

    public function lines()      { return $this->hasMany(PayrollLine::class); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
}
