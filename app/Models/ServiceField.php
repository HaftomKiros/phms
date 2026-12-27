<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceField extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'options' => 'array',
        'visibility_rules' => 'array',
    ];
}

