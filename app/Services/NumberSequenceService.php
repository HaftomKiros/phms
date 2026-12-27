<?php

namespace App\Services;

use App\Models\NumberSequence;
use Illuminate\Support\Facades\DB;

class NumberSequenceService
{
    /** Generate a tenant-scoped document number like QTN-ADDIS-00012. */
    public static function next(string $type, string $prefix, int $pad = 5): string
    {
        $pressId = \App\Support\TenantContext::id();
        if (! $pressId) {
            throw new \RuntimeException('No printing press context.');
        }

        return DB::transaction(function () use ($pressId, $type, $prefix, $pad) {
            $seq = NumberSequence::withoutGlobalScopes()
                ->where('printing_press_id', $pressId)
                ->where('type', $type)
                ->lockForUpdate()
                ->first();

            if (! $seq) {
                $seq = NumberSequence::withoutGlobalScopes()->create([
                    'printing_press_id' => $pressId,
                    'type' => $type,
                    'prefix' => $prefix,
                    'next_number' => 1,
                    'pad_length' => (string) $pad,
                ]);
            }

            $n = $seq->next_number;
            $seq->increment('next_number');

            return $seq->prefix.$n.'';
        });
    }
}
