<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\DesignTask;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\ProductionJob;
use App\Models\PrintingPress;
use App\Models\Quotation;
use App\Models\Service;
use App\Models\WastageRecord;
use App\Support\TenantContext;
use Illuminate\Console\Command;

class VerifyMultiTenant extends Command
{
    protected $signature   = 'phms:verify-tenant';
    protected $description = 'Verify multi-tenant isolation across all presses';

    public function handle(): int
    {
        $this->info('=== PHMS Multi-Tenant Isolation Verification ===');
        $this->newLine();

        $presses = PrintingPress::where('status', 'active')->get(['id', 'name', 'slug']);
        $this->info('Active presses: '.$presses->count());

        $rows = [];
        foreach ($presses as $press) {
            app(TenantContext::class)->setPressId($press->id);

            $rows[] = [
                $press->name,
                $this->count(Customer::class, $press->id),
                $this->count(Order::class, $press->id),
                $this->count(Service::class, $press->id),
                $this->count(InventoryItem::class, $press->id),
                $this->count(ProductionJob::class, $press->id),
                $this->count(WastageRecord::class, $press->id),
                $this->count(Quotation::class, $press->id),
                $this->count(DesignTask::class, $press->id),
            ];
        }

        $this->table(
            ['Press', 'Customers', 'Orders', 'Services', 'Inventory', 'Jobs', 'Wastage', 'Quotations', 'DesignTasks'],
            $rows
        );

        // Cross-press leak test: set press to Addis (id=1), query Aman's data (id=3)
        $addisId = PrintingPress::where('slug', 'addis-printing')->value('id') ?? 1;
        $amanId  = PrintingPress::where('slug', 'aman-printing')->value('id') ?? 3;

        app(TenantContext::class)->setPressId($addisId);

        // With press = Addis, try to get Aman customers (should be 0)
        $leaked = Customer::withoutGlobalScope('press')
            ->where('printing_press_id', $amanId)
            ->count(); // Raw — this WOULD leak; we're testing the scope

        $scopedLeak = Customer::count(); // Uses global scope (Addis context)
        $amanCustomers = Customer::withoutGlobalScope('press')->where('printing_press_id', $amanId)->count();

        $this->newLine();
        $this->info('Cross-tenant isolation test (Addis context, querying Aman data):');
        $this->table(['Check', 'Expected', 'Got', 'Status'], [
            ['Addis scoped Customer::count()', 'Addis-only', $scopedLeak, $scopedLeak <= 5 ? '✅' : '❌'],
            ['Aman customers (raw, should be 5)', '5', $amanCustomers, $amanCustomers === 5 ? '✅' : '❌'],
            ['Addis count < Aman count (isolation)', 'TRUE', $scopedLeak < $amanCustomers ? 'TRUE' : 'FALSE', $scopedLeak < $amanCustomers ? '✅' : '❌'],
        ]);

        // Check all controllers have explicit press filter
        $controllers = glob(app_path('Http/Controllers/Api/V1/*.php'));
        $this->newLine();
        $this->info('API Controller press-scoping audit:');
        $ctrlRows = [];
        foreach ($controllers as $f) {
            $content = file_get_contents($f);
            $name    = basename($f, '.php');
            $hasPid  = str_contains($content, 'pid()') || str_contains($content, 'TenantContext::id()');
            $hasWOS  = str_contains($content, 'withoutGlobalScope');
            $hasAssert = str_contains($content, 'assertOwnership') || str_contains($content, 'abort_unless') ;
            $ctrlRows[] = [
                $name,
                $hasPid   ? '✅' : ($name === 'AuthController' ? 'N/A' : '❌'),
                $hasWOS   ? '✅' : ($name === 'AuthController' ? 'N/A' : '❌'),
                $hasAssert? '✅' : '❌',
            ];
        }
        $this->table(['Controller', 'Uses pid()', 'withoutGlobalScope', 'abort_unless'], $ctrlRows);

        $this->newLine();
        $this->info('=== Verification Complete ===');

        return self::SUCCESS;
    }

    private function count(string $model, int $pid): int
    {
        return (int) $model::withoutGlobalScope('press')
            ->where('printing_press_id', $pid)
            ->count();
    }
}
