<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignFile extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function task()
    {
        return $this->belongsTo(DesignTask::class, 'design_task_id');
    }

    public function versions()
    {
        return $this->hasMany(DesignFileVersion::class)->orderByDesc('version_no');
    }

    public function latestVersion()
    {
        return $this->hasOne(DesignFileVersion::class)->latestOfMany('version_no');
    }

    public function approvedVersion()
    {
        return $this->belongsTo(DesignFileVersion::class, 'approved_version_id');
    }

    /** Add a new version without replacing previous ones (SRS 13.2). */
    public function addVersion(DesignFileVersion $version): DesignFileVersion
    {
        $this->current_version_no += 1;
        $version->version_no = $this->current_version_no;
        $version->save();
        $this->save();

        return $version;
    }

    /** Record an approval decision against the exact version (SRS 13.3). */
    public function recordApproval(DesignFileVersion $version, string $decision, ?User $approver = null, ?string $note = null): DesignApproval
    {
        $approval = DesignApproval::create([
            'design_file_version_id' => $version->id,
            'decision' => $decision,
            'approver_type' => 'manager',
            'approved_by' => $approver?->id ?? auth()->id(),
            'note' => $note,
        ]);

        if ($decision === 'approved') {
            $this->approved_version_id = $version->id;
            $this->save();
            $this->task->update(['status' => 'approved']);
            $this->task->orderItem->update(['design_status' => 'approved']);
        } else {
            $this->task->recordRevision();
        }

        return $approval;
    }
}
