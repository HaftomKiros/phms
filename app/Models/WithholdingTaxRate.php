<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class WithholdingTaxRate extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];
    protected $casts = ['active' => 'boolean'];
    public function transactions() { return $this->hasMany(WithholdingTaxTransaction::class); }
}
