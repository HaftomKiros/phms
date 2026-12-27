<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintingPress extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = ['settings' => 'array'];

    public function memberships()
    {
        return $this->hasMany(PressMembership::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function warehouses()
    {
        return $this->hasMany(Warehouse::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function isPlatform(): bool
    {
        return false;
    }
}
