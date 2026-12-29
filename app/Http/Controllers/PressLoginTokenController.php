<?php

namespace App\Http\Controllers;

use App\Models\PressMembership;
use App\Models\PressLoginToken;
use App\Models\PrintingPress;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class PressLoginTokenController extends Controller
{
    /**
     * Step 1 — Admin requests a one-time token for a specific press.
     * Returns a URL that opens the press as the owner in a new tab.
     * Called via GET /press-login-token/{press}
     */
    public function generate(Request $request, PrintingPress $press)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);
        abort_unless($press->status === 'active', 403, 'Press is not active.');

        // Find the press Owner (or first active member)
        $ownerMembership = PressMembership::where('printing_press_id', $press->id)
            ->where('role', 'owner')
            ->first();

        if (! $ownerMembership) {
            $ownerMembership = PressMembership::where('printing_press_id', $press->id)->first();
        }

        abort_unless((bool) $ownerMembership, 404, 'No staff found for this press. Add an owner first.');

        $ownerUser = $ownerMembership->user;

        // Generate a one-time token
        $token = PressLoginToken::generate($press, $ownerUser, $request->user());

        // Redirect to the consumption URL (this URL will be opened in the new tab)
        return redirect()->route('press-login.consume', ['token' => $token->token]);
    }

    /**
     * Step 2 — Consume the token: log in as the owner user, set press context.
     * Called via GET /press-login/{token}
     */
    public function consume(Request $request, string $token)
    {
        $record = PressLoginToken::where('token', $token)->first();

        abort_unless((bool) $record,          404, 'Token not found.');
        abort_unless($record->isValid(),       410, 'Token has expired or was already used.');

        // Mark used immediately (one-time only)
        $record->update(['used' => true]);

        $user  = $record->user;
        $press = $record->press;

        // Log in as the owner user (replaces the current admin session in this tab)
        auth()->login($user);
        $request->session()->regenerate();

        // Set press context for this session
        session(['current_press_id' => $press->id]);
        app(TenantContext::class)->resolveForSession($user);

        return redirect()->route('filament.admin.pages.dashboard');
    }
}
