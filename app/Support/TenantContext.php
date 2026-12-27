<?php

namespace App\Support;

use App\Models\PrintingPress;
use App\Models\PressMembership;
use App\Models\User;

class TenantContext
{
    protected ?int $pressId = null;
    protected ?PressMembership $membership = null;

    public function setMembership(?PressMembership $membership): void
    {
        $this->membership = $membership;
        $this->pressId = $membership?->printing_press_id;
    }

    public function setPressId(?int $pressId): void
    {
        $this->pressId = $pressId;
        $this->membership = null;
    }

    public static function id(): ?int
    {
        return app(static::class)->pressId;
    }

    public static function membership(): ?PressMembership
    {
        return app(static::class)->membership;
    }

    public static function press(): ?PrintingPress
    {
        $id = static::id();

        return $id ? PrintingPress::withoutGlobalScopes()->find($id) : null;
    }

    /** Resolve the tenant for a web session from validated membership/session keys. */
    public static function resolveForSession(User $user): void
    {
        $memberships = $user->pressMemberships()->with('printingPress')->get();

        $active = $memberships->filter(fn ($m) => $m->printingPress->status === 'active');

        $requested = session('current_press_id');
        $membership = $active->firstWhere('printing_press_id', $requested)
            ?? $active->firstWhere('is_default', true)
            ?? $active->first();

        app(static::class)->setMembership($membership);

        if ($membership) {
            session(['current_press_id' => $membership->printing_press_id]);
        }
    }

    /** Resolve the tenant for an API request from the Sanctum token name (membership-{id}). */
    public static function resolveForToken(User $user, ?string $tokenName): void
    {
        $membershipId = null;
        if ($tokenName && str_starts_with($tokenName, 'membership-')) {
            $membershipId = (int) substr($tokenName, strlen('membership-'));
        }

        $membership = $membershipId
            ? $user->pressMemberships()->whereKey($membershipId)->first()
            : $user->pressMemberships()->where('is_default', true)->first();

        app(static::class)->setMembership($membership);
    }

    public static function slug(): ?string
    {
        return static::press()?->slug;
    }

    public static function currency(): string
    {
        return static::press()?->currency ?? 'ETB';
    }
}
