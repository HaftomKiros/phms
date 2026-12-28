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
                // Try to resolve from TenantContext first
                $pressId = TenantContext::id();

                // If still null, try to resolve from the current session user
                if ($pressId === null && ($user = auth()->user())) {
                    TenantContext::resolveForSession($user);
                    $pressId = TenantContext::id();
                }

                if ($pressId !== null) {
                    $model->printing_press_id = $pressId;
                } else {
                    throw new \RuntimeException(
                        'Cannot create '.class_basename(static::class).': no active printing press context. '
                        .'Ensure the user is authenticated and belongs to a press.'
                    );
                }
            }
        });
    }
}
