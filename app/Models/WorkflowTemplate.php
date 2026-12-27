<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowTemplate extends Model
{
    use BelongsToPress, HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['active' => 'boolean'];

    public function stages()
    {
        return $this->hasMany(WorkflowStage::class)->orderBy('sequence');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
