<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];

    public function statements() { return $this->hasMany(BankStatement::class); }

    public function currentBalance(): float
    {
        $last = $this->statements()->where('status','reconciled')->orderByDesc('period_month')->first();
        return $last ? (float)$last->closing_balance : (float)$this->opening_balance;
    }
}
