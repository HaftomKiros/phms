<?php

namespace App\Providers\Filament;

use App\Filament\Middleware\EnsureUserCanAccessPanel;
use App\Http\Middleware\ResolveTenantContext;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->brandName('PHMS')
            ->colors(['primary' => Color::Sky])
            // Read login panel HTML from a static file — no Blade compilation overhead
            ->renderHook(
                PanelsRenderHook::SIMPLE_LAYOUT_START,
                fn (): HtmlString => new HtmlString(
                    file_get_contents(resource_path('views/filament/partials/login-panel.blade.php'))
                ),
                scopes: [\App\Filament\Pages\Auth\Login::class],
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn (): HtmlString => $this->superAdminBanner(),
            )
            ->resources($this->getResources())
            ->pages([
                \App\Filament\Pages\Dashboard::class,
                \App\Filament\Pages\FinancialReports::class,
                \App\Filament\Pages\PayrollTaxCalculator::class,
                \App\Filament\Pages\EthiopianTaxDashboard::class,
            ])
            ->widgets([
                AccountWidget::class,
                \App\Filament\Widgets\SuperAdminStats::class,
                \App\Filament\Widgets\SuperAdminPressTable::class,
                \App\Filament\Widgets\PressDashboardStats::class,
                \App\Filament\Widgets\MonthlySalesChart::class,
                \App\Filament\Widgets\YearlySalesChart::class,
                \App\Filament\Widgets\DailyOrdersChart::class,
                \App\Filament\Widgets\ServiceBreakdownChart::class,
                \App\Filament\Widgets\ProductionStatusChart::class,
                \App\Filament\Widgets\WastageMonthlyChart::class,
                \App\Filament\Widgets\TopCustomersChart::class,
                \App\Filament\Widgets\OrderStatusFunnel::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                ResolveTenantContext::class,
                EnsureUserCanAccessPanel::class,
            ]);
    }

    private function superAdminBanner(): HtmlString
    {
        $user = auth()->user();

        // Only show when Super Admin is inside a press
        if (!$user || !$user->isSuperAdmin()) {
            return new HtmlString('');
        }

        $pressId = \App\Support\TenantContext::id();
        if (!$pressId) {
            return new HtmlString('');
        }

        $press = \App\Models\PrintingPress::find($pressId);
        if (!$press) {
            return new HtmlString('');
        }

        $exitUrl     = url('/exit-press');
        $allPresses  = \App\Models\PrintingPress::where('status','active')->orderBy('name')->get(['id','name','slug']);

        // Build switch-press links (open in new tab)
        $switchLinks = '';
        foreach ($allPresses as $p) {
            if ($p->id === $pressId) continue; // skip current
            $switchLinks .= '<a href="'.url('/switch-press/'.$p->id).'" target="_blank"
               style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);
                      color:rgba(255,255,255,.85);padding:.25rem .65rem;border-radius:6px;
                      text-decoration:none;font-size:.72rem;white-space:nowrap;">'
               .e($p->name).' ↗</a> ';
        }

        return new HtmlString('
<div style="background:linear-gradient(135deg,#1e3a5f,#0f172a);color:#fff;
            padding:.55rem 1.5rem;display:flex;align-items:center;justify-content:space-between;
            flex-wrap:wrap;gap:.5rem;
            font-family:ui-sans-serif,system-ui,sans-serif;font-size:.82rem;
            border-bottom:2px solid #f59e0b;position:sticky;top:0;z-index:9999;">
    <div style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap;">
        <span style="background:#f59e0b;color:#0f172a;padding:.2rem .6rem;border-radius:999px;
                     font-weight:800;font-size:.7rem;letter-spacing:.05em;">ADMIN VIEW</span>
        <strong>'.e($press->name).'</strong>
        <span style="color:rgba(255,255,255,.45)">|</span>
        <span style="color:rgba(255,255,255,.55);font-size:.75rem;">Switch press:</span>
        '.$switchLinks.'
    </div>
    <a href="'.$exitUrl.'"
       style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);
              color:#fff;padding:.3rem .85rem;border-radius:7px;text-decoration:none;
              font-weight:600;font-size:.78rem;"
       onmouseover="this.style.background=\'rgba(255,255,255,.22)\'"
       onmouseout="this.style.background=\'rgba(255,255,255,.12)\'">
        ← Exit to Platform
    </a>
</div>');
    }

    private function getResources(): array
    {
        return [
            \App\Filament\Resources\PrintingPresses\PrintingPressResource::class,
            \App\Filament\Resources\Branches\BranchResource::class,
            \App\Filament\Resources\Warehouses\WarehouseResource::class,
            \App\Filament\Resources\Departments\DepartmentResource::class,
            \App\Filament\Resources\Staff\StaffResource::class,
            \App\Filament\Resources\Units\UnitResource::class,
            \App\Filament\Resources\ServiceCategories\ServiceCategoryResource::class,
            \App\Filament\Resources\Services\ServiceResource::class,
            \App\Filament\Resources\WorkflowTemplates\WorkflowTemplateResource::class,
            \App\Filament\Resources\Customers\CustomerResource::class,
            \App\Filament\Resources\Quotations\QuotationResource::class,
            \App\Filament\Resources\Orders\OrderResource::class,
            \App\Filament\Resources\JobTickets\JobTicketResource::class,
            \App\Filament\Resources\DesignTasks\DesignTaskResource::class,
            \App\Filament\Resources\ProductionJobs\ProductionJobResource::class,
            \App\Filament\Resources\WastageRecords\WastageRecordResource::class,
            \App\Filament\Resources\QualityInspections\QualityInspectionResource::class,
            \App\Filament\Resources\InventoryItems\InventoryItemResource::class,
            \App\Filament\Resources\InventoryCategories\InventoryCategoryResource::class,
            \App\Filament\Resources\StockMovements\StockMovementResource::class,
            \App\Filament\Resources\GoodsReceipts\GoodsReceiptResource::class,
            \App\Filament\Resources\Suppliers\SupplierResource::class,
            \App\Filament\Resources\PurchaseOrders\PurchaseOrderResource::class,
            \App\Filament\Resources\SalesInvoices\SalesInvoiceResource::class,
            \App\Filament\Resources\CustomerPayments\CustomerPaymentResource::class,
            \App\Filament\Resources\Expenses\ExpenseResource::class,
            \App\Filament\Resources\ExpenseCategories\ExpenseCategoryResource::class,
            \App\Filament\Resources\CashAccounts\CashAccountResource::class,
            \App\Filament\Resources\Employees\EmployeeResource::class,
            \App\Filament\Resources\PayrollRuns\PayrollRunResource::class,
            \App\Filament\Resources\BankAccounts\BankAccountResource::class,
        ];
    }
}
