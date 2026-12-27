<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Model;

class BusinessIncomeTaxPeriod extends Model
{
    use BelongsToPress;
    protected $guarded = ['id'];
}
