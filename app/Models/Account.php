<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];

    public function parent()   { return $this->belongsTo(Account::class, 'parent_id'); }
    public function children() { return $this->hasMany(Account::class, 'parent_id'); }
    public function journalLines() { return $this->hasMany(JournalEntryLine::class); }

    public function balance(): float
    {
        $debits  = (float) $this->journalLines()->sum('debit');
        $credits = (float) $this->journalLines()->sum('credit');
        return in_array($this->type, ['asset','expense'])
            ? (float)$this->opening_balance + $debits - $credits
            : (float)$this->opening_balance + $credits - $debits;
    }
}
