<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankStatement extends Model
{
    protected $guarded = ['id'];
    protected $casts   = ['reconciled_at' => 'datetime'];

    public function account()      { return $this->belongsTo(BankAccount::class, 'bank_account_id'); }
    public function lines()        { return $this->hasMany(BankStatementLine::class); }
    public function reconciledBy() { return $this->belongsTo(User::class, 'reconciled_by'); }
}
