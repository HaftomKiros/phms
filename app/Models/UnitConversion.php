<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitConversion extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function fromUnit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function toUnit()
    {
        return $this->belongsTo(Unit::class);
    }

    /** Conversions must be dimensionally valid (SRS 10.3, 9.1). */
    protected static function booted(): void
    {
        static::saving(function ($conversion) {
            $from = Unit::withoutGlobalScopes()->find($conversion->from_unit_id);
            $to = Unit::withoutGlobalScopes()->find($conversion->to_unit_id);

            if ($from && $to && $from->dimension !== $to->dimension) {
                throw new \RuntimeException("Cannot convert between incompatible dimensions ({$from->dimension} -> {$to->dimension}).");
            }
        });
    }
}
