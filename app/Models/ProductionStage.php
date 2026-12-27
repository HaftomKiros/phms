<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionStage extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['started_at' => 'datetime', 'completed_at' => 'datetime'];

    public function job()
    {
        return $this->belongsTo(ProductionJob::class, 'production_job_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function workCenter()
    {
        return $this->belongsTo(WorkCenter::class);
    }

    public function histories()
    {
        return $this->hasMany(ProductionStageHistory::class);
    }

    /** Transition a stage with full history (SRS 7.5, 14.2). */
    public function transition(string $to, ?string $reason = null): self
    {
        $from = $this->status;

        if (! in_array($to, ['pending', 'in_progress', 'completed', 'skipped'], true)) {
            throw new \InvalidArgumentException('Invalid stage status.');
        }

        $this->update([
            'status' => $to,
            'started_at' => $to === 'in_progress' ? now() : $this->started_at,
            'completed_at' => $to === 'completed' ? now() : null,
        ]);

        ProductionStageHistory::create([
            'production_stage_id' => $this->id,
            'from_status' => $from,
            'to_status' => $to,
            'user_id' => auth()->id(),
            'reason' => $reason,
        ]);

        if ($to === 'completed') {
            $next = $this->job->stages()->where('sequence', '>', $this->sequence)->where('status', 'pending')->first();
            if ($next) {
                $next->transition('in_progress');
            } elseif (! $this->job->stages()->where('status', '!=', 'completed')->where('status', '!=', 'skipped')->exists()) {
                $this->job->update(['status' => 'completed', 'completed_at' => now()]);
            }
        }

        return $this;
    }
}
