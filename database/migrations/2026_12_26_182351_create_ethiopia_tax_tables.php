<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Taxpayer Profile (per press) ───────────────────────────────
        Schema::create('taxpayer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('tin', 30)->nullable();                       // Tax Identification Number
            $table->string('vat_registration_number', 40)->nullable();   // VAT reg number
            $table->boolean('vat_registered')->default(false);
            $table->date('vat_registration_date')->nullable();
            $table->string('taxpayer_category', 10)->default('B');       // A (>500k), B (100k-500k), C (<100k)
            $table->decimal('vat_threshold', 14, 2)->default(1000000);   // ETB 1,000,000
            $table->string('tax_jurisdiction')->nullable();               // e.g. ERCA Addis Ababa
            $table->string('business_type', 60)->nullable();             // sole proprietor, PLC, Share Company
            $table->string('sector', 60)->default('printing');
            $table->boolean('vat_inclusive_prices')->default(false);
            $table->string('fiscal_year_end', 5)->default('07-07');      // Ethiopian Hamle (July 7)
            $table->timestamps();
        });

        // ── 2. Withholding Tax (WHT) rates ───────────────────────────────
        Schema::create('withholding_tax_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('type', 60);         // goods_purchase | service_local | service_import | rent | dividend | royalty | other
            $table->string('description');
            $table->decimal('rate_percent', 6, 3);
            $table->decimal('threshold_amount', 14, 2)->default(0); // only apply above this amount
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // ── 3. WHT transactions ───────────────────────────────────────────
        Schema::create('withholding_tax_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('withholding_tax_rate_id')->constrained()->cascadeOnDelete();
            $table->string('direction', 10);    // withheld (we withheld from supplier) | suffered (customer withheld from us)
            $table->string('period_month', 7);  // 2025-06
            $table->string('counterparty_name');
            $table->string('counterparty_tin', 30)->nullable();
            $table->decimal('gross_amount', 14, 2);
            $table->decimal('wht_rate', 6, 3);
            $table->decimal('wht_amount', 14, 2);
            $table->decimal('net_amount', 14, 2);
            $table->string('certificate_number', 60)->nullable();
            $table->date('transaction_date');
            $table->string('reference')->nullable();
            $table->nullableMorphs('source');
            $table->string('status', 20)->default('pending'); // pending|paid|certified
            $table->timestamps();
            $table->index(['printing_press_id', 'period_month', 'direction'], 'wht_press_period_dir_idx');
        });

        // ── 4. Business Income Tax (BIT) ─────────────────────────────────
        Schema::create('business_income_tax_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('tax_year', 9);       // e.g. 2024/2025
            $table->string('period_type', 20)->default('annual'); // annual|quarterly_estimate
            $table->decimal('gross_revenue', 14, 2)->default(0);
            $table->decimal('cost_of_sales', 14, 2)->default(0);
            $table->decimal('gross_profit', 14, 2)->default(0);
            $table->decimal('operating_expenses', 14, 2)->default(0);
            $table->decimal('depreciation_allowance', 14, 2)->default(0);
            $table->decimal('other_deductions', 14, 2)->default(0);
            $table->decimal('taxable_income', 14, 2)->default(0);
            $table->decimal('tax_rate_percent', 6, 3)->default(30); // 30% corporate rate
            $table->decimal('tax_liability', 14, 2)->default(0);
            $table->decimal('wht_credits', 14, 2)->default(0);      // WHT already paid
            $table->decimal('net_tax_payable', 14, 2)->default(0);
            $table->string('status', 20)->default('draft');          // draft|submitted|paid
            $table->timestamps();
            $table->unique(['printing_press_id', 'tax_year', 'period_type'], 'bit_period_unique');
        });

        // ── 5. Tax Returns / Declarations ─────────────────────────────────
        Schema::create('tax_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('tax_type', 30);        // vat|income_tax|withholding|payroll
            $table->string('period', 10);           // 2025-06 or 2024/2025
            $table->string('period_type', 20)->default('monthly'); // monthly|quarterly|annual
            $table->decimal('amount_declared', 14, 2)->default(0);
            $table->decimal('amount_paid', 14, 2)->default(0);
            $table->decimal('penalty', 14, 2)->default(0);
            $table->decimal('interest', 14, 2)->default(0);
            $table->string('status', 20)->default('pending'); // pending|filed|paid|overdue
            $table->date('due_date')->nullable();
            $table->date('filed_date')->nullable();
            $table->date('paid_date')->nullable();
            $table->string('erca_reference', 60)->nullable();      // ERCA submission reference
            $table->string('bank_reference', 60)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['printing_press_id', 'tax_type', 'period'], 'tr_press_type_period_idx');
        });

        // ── 6. Add VAT fields to printing_presses (alter existing table) ─
        // (Handled via taxpayer_profiles above — no alter needed)
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_returns');
        Schema::dropIfExists('business_income_tax_periods');
        Schema::dropIfExists('withholding_tax_transactions');
        Schema::dropIfExists('withholding_tax_rates');
        Schema::dropIfExists('taxpayer_profiles');
    }
};

