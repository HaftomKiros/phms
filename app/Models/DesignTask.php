<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignTask extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function assignments()
    {
        return $this->hasMany(DesignTaskAssignment::class);
    }

    public function designers()
    {
        return $this->belongsToMany(User::class, 'design_task_assignments');
    }

    public function files()
    {
        return $this->hasMany(DesignFile::class);
    }

    public function hasApprovedArtwork(): bool
    {
        return $this->files()
            ->whereNotNull('approved_version_id')
            ->exists();
    }

    public function recordRevision(): void
    {
        $this->increment('revision_count');
        $this->update(['status' => 'revision_requested']);
    }
}
