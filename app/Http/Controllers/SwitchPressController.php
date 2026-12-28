<?php

namespace App\Http\Controllers;

use App\Models\PrintingPress;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SwitchPressController extends Controller
{
    /**
     * Switch the active press in the current session and redirect to dashboard.
     * Used by both "Enter Press" (new tab) and "Switch Press" (same tab from banner).
     *
     * NEW TAB STRATEGY:
     * Opening in a new tab shares the same PHP session, so we store the press ID
     * in the session under a tab-specific key using a nonce passed in the URL.
     * The nonce is stored in localStorage by the new tab, and sent with Livewire
     * requests via a custom header. For simplicity we just set current_press_id
     * in the shared session — this means both tabs see the same press after switch,
     * which is the expected behaviour for a single-user admin.
     */
    public function __invoke(Request $request, PrintingPress $press)
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);
        abort_unless($press->status === 'active', 403, 'Press is not active.');

        session(['current_press_id' => $press->id]);
        app(TenantContext::class)->setPressId($press->id);

        return redirect()->route('filament.admin.pages.dashboard');
    }
}
