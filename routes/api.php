<?php

use App\Http\Controllers\Api\V1\AccountingApiController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\DesignTaskApiController;
use App\Http\Controllers\Api\V1\InventoryApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\ProductionJobApiController;
use App\Http\Controllers\Api\V1\QuotationApiController;
use App\Http\Controllers\Api\V1\ServiceApiController;
use App\Http\Controllers\Api\V1\WastageReportApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware(['auth:sanctum', 'tenant'])->group(function () {

        // ── Auth ──────────────────────────────────────────────
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('me',           [AuthController::class, 'me']);

        // ── Dashboard ─────────────────────────────────────────
        Route::get('dashboard', DashboardController::class);

        // ── Catalogue ─────────────────────────────────────────
        Route::get('services',  [ServiceApiController::class, 'index']);
        Route::post('services', [ServiceApiController::class, 'store']);

        // ── Customers ─────────────────────────────────────────
        Route::apiResource('customers', CustomerController::class);

        // ── Sales ─────────────────────────────────────────────
        Route::get('quotations',                    [QuotationApiController::class, 'index']);
        Route::post('quotations',                   [QuotationApiController::class, 'store']);
        Route::get('quotations/{quotation}',        [QuotationApiController::class, 'show']);
        Route::post('quotations/{quotation}/convert',[QuotationApiController::class, 'convert']);
        Route::get('orders',                        [OrderApiController::class, 'index']);
        Route::get('orders/{order}',                [OrderApiController::class, 'show']);

        // ── Design ────────────────────────────────────────────
        Route::get('design-tasks',                              [DesignTaskApiController::class, 'index']);
        Route::post('design-tasks',                             [DesignTaskApiController::class, 'store']);
        Route::post('design-tasks/{task}/files',                [DesignTaskApiController::class, 'uploadVersion']);
        Route::post('design-files/{file}/versions/{version}/approval', [DesignTaskApiController::class, 'approval']);

        // ── Production ────────────────────────────────────────
        Route::get('production-jobs',                               [ProductionJobApiController::class, 'index']);
        Route::post('production-jobs/{job}/stages/{stage}/complete',[ProductionJobApiController::class, 'completeStage']);
        Route::post('production-jobs/{job}/consumption',            [ProductionJobApiController::class, 'consumption']);
        Route::post('production-jobs/{job}/wastage',                [ProductionJobApiController::class, 'wastage']);

        // ── Inventory ─────────────────────────────────────────
        Route::get('inventory/items',      [InventoryApiController::class, 'items']);
        Route::post('inventory/receipts',  [InventoryApiController::class, 'receipt']);
        Route::post('inventory/issues',    [InventoryApiController::class, 'issue']);
        Route::post('inventory/transfers', [InventoryApiController::class, 'transfer']);

        // ── Reports ───────────────────────────────────────────
        Route::get('reports/wastage',      WastageReportApiController::class);

        // ── Accounting (Payroll, VAT, P&L, Balance Sheet) ─────
        Route::prefix('accounting')->group(function () {
            // Payroll
            Route::get('employees',                  [AccountingApiController::class, 'employees']);
            Route::post('employees',                 [AccountingApiController::class, 'storeEmployee']);
            Route::get('payroll-runs',               [AccountingApiController::class, 'payrollRuns']);
            Route::post('payroll-runs/generate',     [AccountingApiController::class, 'generatePayroll']);
            Route::post('payroll-runs/{run}/approve',[AccountingApiController::class, 'approvePayroll']);
            Route::post('payroll-runs/{run}/pay',    [AccountingApiController::class, 'markPaid']);
            Route::get('payroll-runs/{run}/lines',   [AccountingApiController::class, 'payrollLines']);
            Route::get('tax-calculator',             [AccountingApiController::class, 'taxCalculator']);

            // Financial statements
            Route::get('reports/profit-loss',   [AccountingApiController::class, 'profitAndLoss']);
            Route::get('reports/balance-sheet', [AccountingApiController::class, 'balanceSheet']);
            Route::get('reports/cash-flow',     [AccountingApiController::class, 'cashFlow']);
            Route::get('reports/vat',           [AccountingApiController::class, 'vatReport']);
        });

        // ── Ethiopian Tax (full ERCA compliance) ──────────────────────────
        Route::prefix('tax')->group(function () {
            Route::get('profile',                        [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'profile']);
            Route::put('profile',                        [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'updateProfile']);
            Route::get('vat/{period}',                   [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'vatReturn']);
            Route::get('wht/rates',                      [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'whtRates']);
            Route::get('wht/{period}',                   [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'whtSummary']);
            Route::post('wht/record',                    [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'recordWHT']);
            Route::get('wht/calculator',                 [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'whtCalculator']);
            Route::get('business-income/{year}',         [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'businessIncomeTax']);
            Route::get('calendar/{year}',                [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'taxCalendar']);
            Route::get('returns',                        [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'taxReturns']);
            Route::post('returns/vat/{period}',          [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'createVatReturn']);
            Route::post('returns/payroll/{period}',      [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'createPayrollReturn']);
            Route::post('returns/{taxReturn}/mark-filed',[\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'markFiled']);
            Route::post('returns/{taxReturn}/mark-paid', [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'markPaidReturn']);
            Route::get('turnover-calculator',            [\App\Http\Controllers\Api\V1\EthiopianTaxApiController::class, 'totCalculator']);
        });
    });
});
