<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignFileVersion extends Model
{
    protected $guarded = ['id'];

    public function file()
    {
        return $this->belongsTo(DesignFile::class, 'design_file_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function approvals()
    {
        return $this->hasMany(DesignApproval::class);
    }

    public function comments()
    {
        return $this->hasMany(DesignComment::class);
    }
}
