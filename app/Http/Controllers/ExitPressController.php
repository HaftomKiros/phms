<?php

namespace App\Http\Controllers;

use App\Support\TenantContext;
use Illuminate\Http\Request;

class ExitPressController extends Controller
{
    public function __invoke(Request $request)
    {
        // Super Admin exits the press context — returns to platform dashboard
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        session()->forget('current_press_id');
        app(TenantContext::class)->setPressId(null);

        return redirect()->route('filament.admin.pages.dashboard')
            ->with('status', 'Returned to platform view.');
    }
}
