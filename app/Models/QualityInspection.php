<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QualityInspection extends Model
{
    use HasFactory, BelongsToPress;

    protected $guarded = ['id'];}

