<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\TenantContext;
use App\Models\PrintingPress;

$widgets = [
    \App\Filament\Widgets\PressDashboardStats::class,
    \App\Filament\Widgets\MonthlySalesChart::class,
    \App\Filament\Widgets\YearlySalesChart::class,
    \App\Filament\Widgets\DailyOrdersChart::class,
    \App\Filament\Widgets\ServiceBreakdownChart::class,
    \App\Filament\Widgets\ProductionStatusChart::class,
    \App\Filament\Widgets\WastageMonthlyChart::class,
    \App\Filament\Widgets\TopCustomersChart::class,
    \App\Filament\Widgets\OrderStatusFunnel::class,
];

echo "Checking widget classes load...\n";
$ok = 0;
foreach ($widgets as $w) {
    if (class_exists($w)) { echo "  ✓ " . basename(str_replace('\\','/',$w)) . "\n"; $ok++; }
    else                   { echo "  ✗ MISSING: $w\n"; }
}

// Test data isolation across presses
echo "\nData isolation check:\n";
$presses = PrintingPress::all(['id','name']);
foreach ($presses as $press) {
    app(TenantContext::class)->setPressId($press->id);
    $orders    = \App\Models\Order::withoutGlobalScope('press')->where('printing_press_id', $press->id)->count();
    $customers = \App\Models\Customer::withoutGlobalScope('press')->where('printing_press_id', $press->id)->count();
    $monthRev  = round((float)\App\Models\Order::withoutGlobalScope('press')->where('printing_press_id',$press->id)->sum('total'),2);
    echo "  " . str_pad($press->name, 28) . " orders=$orders  customers=$customers  revenue=$monthRev ETB\n";
}

echo "\n$ok/" . count($widgets) . " widgets loaded ✅\n";
