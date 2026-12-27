<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];
    protected $casts   = ['entry_date' => 'date'];

    public function lines()     { return $this->hasMany(JournalEntryLine::class); }
    public function source()    { return $this->morphTo(); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function isBalanced(): bool
    {
        $debits  = (float) $this->lines()->sum('debit');
        $credits = (float) $this->lines()->sum('credit');
        return abs($debits - $credits) < 0.01;
    }
}
