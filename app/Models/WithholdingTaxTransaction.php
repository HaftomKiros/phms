<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class WithholdingTaxTransaction extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];
    protected $casts = ['transaction_date' => 'date'];
    public function rate()   { return $this->belongsTo(WithholdingTaxRate::class, 'withholding_tax_rate_id'); }
    public function source() { return $this->morphTo(); }
}
