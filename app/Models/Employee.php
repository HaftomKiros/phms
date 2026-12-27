<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use BelongsToPress, HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    protected $casts   = ['joined_date' => 'date', 'terminated_date' => 'date', 'active' => 'boolean'];

    public function user()   { return $this->belongsTo(User::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function payrollLines() { return $this->hasMany(PayrollLine::class); }

    public function grossSalary(): float
    {
        return (float) $this->basic_salary
            + (float) $this->transport_allowance
            + (float) $this->housing_allowance
            + (float) $this->other_allowance;
    }
}
