<?php

namespace App\Console\Commands;

use App\Models\PrintingPress;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Console\Command;

class VerifyAdminNav extends Command
{
    protected $signature   = 'phms:verify-admin-nav';
    protected $description = 'Verify Super Admin navigation visibility rules';

    public function handle(): int
    {
        $this->info('=== SUPER ADMIN NAVIGATION VISIBILITY ===');
        $this->newLine();

        $admin  = User::where('email', 'admin@phms.test')->first();
        $owner  = User::where('email', 'aman.owner@phms.test')->first();
        $amanId = PrintingPress::where('slug', 'aman-printing')->value('id');

        $pressResources = [
            'CustomerResource'      => \App\Filament\Resources\Customers\CustomerResource::class,
            'OrderResource'         => \App\Filament\Resources\Orders\OrderResource::class,
            'BranchResource'        => \App\Filament\Resources\Branches\BranchResource::class,
            'SalesInvoiceResource'  => \App\Filament\Resources\SalesInvoices\SalesInvoiceResource::class,
            'InventoryItemResource' => \App\Filament\Resources\InventoryItems\InventoryItemResource::class,
            'EmployeeResource'      => \App\Filament\Resources\Employees\EmployeeResource::class,
            'ProductionJobResource' => \App\Filament\Resources\ProductionJobs\ProductionJobResource::class,
        ];

        // ── SCENARIO 1: Admin, no press ──────────────────────
        auth()->setUser($admin);
        app(TenantContext::class)->setPressId(null);
        $this->info('Scenario 1: Admin logged in, NO press selected');
        $this->line('  → Should see ONLY: Dashboard, Printing Presses');
        $this->line('  → Should NOT see: any press-level module');

        $rows = [];
        foreach ($pressResources as $name => $class) {
            $visible = $class::canViewAny();
            $rows[]  = [$name, $visible ? '❌ VISIBLE (bug)' : '✅ HIDDEN'];
        }
        $ppVisible = \App\Filament\Resources\PrintingPresses\PrintingPressResource::canViewAny();
        $rows[]    = ['PrintingPressResource', $ppVisible ? '✅ VISIBLE' : '❌ HIDDEN (bug)'];
        $this->table(['Resource', 'Visibility'], $rows);

        // ── SCENARIO 2: Admin inside a press ─────────────────
        app(TenantContext::class)->setPressId($amanId);
        $this->info('Scenario 2: Admin inside Aman Press');
        $this->line('  → Should see ALL resources');

        $rows2 = [];
        foreach ($pressResources as $name => $class) {
            $visible = $class::canViewAny();
            $rows2[] = [$name, $visible ? '✅ VISIBLE' : '❌ HIDDEN (bug)'];
        }
        $this->table(['Resource', 'Visibility'], $rows2);

        // ── SCENARIO 3: Press owner ───────────────────────────
        auth()->setUser($owner);
        // Properly resolve via session so membership is loaded
        TenantContext::resolveForSession($owner);
        $this->info('Scenario 3: Press Owner (Aman Press)');
        $this->line('  → Should NOT see PrintingPressResource');
        $this->line('  → Should see press modules they have permission for');

        $ppOwner  = \App\Filament\Resources\PrintingPresses\PrintingPressResource::canViewAny();
        $custOwner= \App\Filament\Resources\Customers\CustomerResource::canViewAny();
        $this->table(['Check', 'Result'], [
            ['PrintingPressResource', !$ppOwner  ? '✅ HIDDEN (correct)' : '❌ VISIBLE (security bug)'],
            ['CustomerResource',       $custOwner ? '✅ VISIBLE (correct)'  : '❌ HIDDEN (permission bug)'],
        ]);

        // ── Summary ───────────────────────────────────────────
        $allOk = true;
        auth()->setUser($admin); app(TenantContext::class)->setPressId(null);
        foreach ($pressResources as $class) {
            if ($class::canViewAny()) $allOk = false;
        }
        if (!\App\Filament\Resources\PrintingPresses\PrintingPressResource::canViewAny()) $allOk = false;

        app(TenantContext::class)->setPressId($amanId);
        foreach ($pressResources as $class) {
            if (!$class::canViewAny()) $allOk = false;
        }

        auth()->setUser($owner);
        TenantContext::resolveForSession($owner);
        if (!\App\Filament\Resources\Customers\CustomerResource::canViewAny()) $allOk = false;

        $this->newLine();
        $allOk ? $this->info('ALL CHECKS PASSED ✅') : $this->error('SOME CHECKS FAILED ❌');

        return self::SUCCESS;
    }
}
