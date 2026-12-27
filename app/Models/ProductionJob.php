<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionJob extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function jobTicket()
    {
        return $this->belongsTo(JobTicket::class);
    }

    public function workflowTemplate()
    {
        return $this->belongsTo(WorkflowTemplate::class);
    }

    public function workCenter()
    {
        return $this->belongsTo(WorkCenter::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function stages()
    {
        return $this->hasMany(ProductionStage::class)->orderBy('sequence');
    }

    public function outputs()
    {
        return $this->hasMany(ProductionOutput::class);
    }

    public function wastageRecords()
    {
        return $this->hasMany(WastageRecord::class);
    }

    public function inspections()
    {
        return $this->hasMany(QualityInspection::class);
    }

    public function materialMovements()
    {
        return $this->morphMany(StockMovement::class, 'source');
    }

    /** Block production release when an unapproved artwork is required (SRS 13.3). */
    public function artworkApproved(): bool
    {
        $item = $this->orderItem;

        if (! $item?->service?->design_required) {
            return true;
        }

        $policy = $item->service->approval_policy;
        if ($policy === 'none') {
            return true;
        }

        return $item->designTasks()->whereHas('files', fn ($q) => $q->whereNotNull('approved_version_id'))->exists()
            || $item->design_status === 'approved';
    }

    public function start(): void
    {
        if (! $this->artworkApproved()) {
            throw new \RuntimeException('Artwork approval is required before production starts.');
        }
        $this->update(['status' => 'in_progress', 'started_at' => now()]);
        $this->jobTicket?->update(['status' => 'in_progress']);
    }

    public function recordOutput(float $good, float $rejected = 0): void
    {
        ProductionOutput::create([
            'production_job_id' => $this->id,
            'production_stage_id' => $this->stages()->where('status', 'in_progress')->orderByDesc('sequence')->first()?->id,
            'good_quantity' => $good,
            'rejected_quantity' => $rejected,
            'recorded_by' => auth()->id(),
        ]);

        $this->increment('good_quantity', $good);
        $this->increment('rejected_quantity', $rejected);

        if ($this->fresh()->good_quantity >= $this->planned_quantity) {
            $this->update(['status' => 'completed', 'completed_at' => now()]);
            $this->jobTicket?->update(['status' => 'completed']);
            $this->orderItem->order->update(['status' => 'completed']);
        }
    }
}
