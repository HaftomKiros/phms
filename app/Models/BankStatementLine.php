<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankStatementLine extends Model
{
    protected $guarded = ['id'];
    protected $casts   = ['transaction_date' => 'date', 'matched' => 'boolean'];

    public function statement() { return $this->belongsTo(BankStatement::class, 'bank_statement_id'); }
    public function matchedTo() { return $this->morphTo(); }
}
