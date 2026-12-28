<?php

namespace App\Http\Controllers;

use App\Models\PrintingPress;
use App\Support\TenantContext;

class SwitchPressController extends Controller
{
    public function __invoke(PrintingPress $press)
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);
        abort_unless($press->status === 'active', 403, 'Press is not active.');

        session(['current_press_id' => $press->id]);
        app(TenantContext::class)->setPressId($press->id);

        return redirect()->route('filament.admin.pages.dashboard')
            ->with('status', 'Switched to: '.$press->name);
    }
}
