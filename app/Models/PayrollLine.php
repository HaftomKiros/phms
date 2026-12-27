<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollLine extends Model
{
    protected $guarded = ['id'];

    public function run()      { return $this->belongsTo(PayrollRun::class, 'payroll_run_id'); }
    public function employee() { return $this->belongsTo(Employee::class); }
}
