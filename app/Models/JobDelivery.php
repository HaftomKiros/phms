<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Concerns\BelongsToPress;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobDelivery extends Model
{
    use HasFactory, BelongsToPress;

    protected $guarded = ['id'];}

