<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;

trait BelongsToPress
{
    public function printingPress()
    {
        return $this->belongsTo(\App\Models\PrintingPress::class, 'printing_press_id');
    }

    public function press(): ?\App\Models\PrintingPress
    {
        return $this->printingPress()->first();
    }

    protected static function bootBelongsToPress(): void
    {
        static::addGlobalScope('press', function ($query) {
            $pressId = TenantContext::id();
            if ($pressId !== null) {
                $query->where($query->getModel()->getTable().'.printing_press_id', $pressId);
            }
        });

        static::creating(function ($model) {
            if (empty($model->printing_press_id)) {
                $model->printing_press_id = TenantContext::id();
            }
        });
    }
}
