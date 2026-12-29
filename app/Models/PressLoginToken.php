<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PressLoginToken extends Model
{
    protected $guarded = ['id'];
    protected $casts   = ['expires_at' => 'datetime', 'used' => 'boolean'];

    public function press()     { return $this->belongsTo(PrintingPress::class, 'press_id'); }
    public function user()      { return $this->belongsTo(User::class, 'user_id'); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    /** Generate a one-time token that lets the holder log in as $user inside $press. */
    public static function generate(PrintingPress $press, User $user, User $admin): self
    {
        // Clean up expired tokens for this press
        static::where('press_id', $press->id)->where('expires_at', '<', now())->delete();

        return static::create([
            'token'      => Str::random(64),
            'press_id'   => $press->id,
            'user_id'    => $user->id,
            'created_by' => $admin->id,
            'expires_at' => now()->addMinutes(5), // 5-minute window
            'used'       => false,
        ]);
    }

    public function isValid(): bool
    {
        return !$this->used && $this->expires_at->isFuture();
    }
}
