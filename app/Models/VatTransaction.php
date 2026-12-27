<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class VatTransaction extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];

    public function source() { return $this->morphTo(); }
}
