<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Employees ─────────────────────────────────────────────────────
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_no', 40)->nullable();
            $table->string('full_name');
            $table->string('position')->nullable();
            $table->string('department')->nullable();
            $table->string('employment_type', 20)->default('permanent'); // permanent|contract|part_time
            $table->string('tin_number', 60)->nullable();
            $table->string('pension_number', 60)->nullable();
            $table->decimal('basic_salary', 14, 2)->default(0);
            $table->decimal('transport_allowance', 14, 2)->default(0);
            $table->decimal('housing_allowance', 14, 2)->default(0);
            $table->decimal('other_allowance', 14, 2)->default(0);
            $table->date('joined_date')->nullable();
            $table->date('terminated_date')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // ── Payroll runs ──────────────────────────────────────────────────
        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('period_month', 7); // e.g. 2025-06
            $table->string('status', 20)->default('draft'); // draft|approved|paid
            $table->decimal('total_gross', 14, 2)->default(0);
            $table->decimal('total_income_tax', 14, 2)->default(0);
            $table->decimal('total_employee_pension', 14, 2)->default(0);
            $table->decimal('total_employer_pension', 14, 2)->default(0);
            $table->decimal('total_net_pay', 14, 2)->default(0);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->unique(['printing_press_id', 'period_month']);
        });

        // ── Payroll lines (one per employee per run) ───────────────────────
        Schema::create('payroll_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('basic_salary', 14, 2)->default(0);
            $table->decimal('transport_allowance', 14, 2)->default(0);
            $table->decimal('housing_allowance', 14, 2)->default(0);
            $table->decimal('other_allowance', 14, 2)->default(0);
            $table->decimal('overtime_pay', 14, 2)->default(0);
            $table->decimal('bonus', 14, 2)->default(0);
            $table->decimal('gross_salary', 14, 2)->default(0);
            $table->decimal('taxable_income', 14, 2)->default(0);
            $table->decimal('income_tax', 14, 2)->default(0);       // employee pays
            $table->decimal('employee_pension', 14, 2)->default(0); // 7% employee
            $table->decimal('employer_pension', 14, 2)->default(0); // 11% employer
            $table->decimal('other_deductions', 14, 2)->default(0);
            $table->decimal('net_pay', 14, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // ── Tax rates (Ethiopian income tax bands, configurable) ───────────
        Schema::create('income_tax_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->decimal('from_amount', 14, 2);
            $table->decimal('to_amount', 14, 2)->nullable(); // null = unlimited
            $table->decimal('rate_percent', 6, 3);
            $table->decimal('deductible_amount', 14, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ── VAT transactions ──────────────────────────────────────────────
        Schema::create('vat_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10); // output|input
            $table->string('period_month', 7); // 2025-06
            $table->string('reference')->nullable();
            $table->decimal('net_amount', 14, 2);
            $table->decimal('vat_rate', 6, 3)->default(15.000);
            $table->decimal('vat_amount', 14, 2);
            $table->nullableMorphs('source');
            $table->timestamps();
            $table->index(['printing_press_id', 'period_month', 'type']);
        });

        // ── Bank accounts & reconciliation ────────────────────────────────
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('account_name');
            $table->string('currency', 8)->default('ETB');
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('bank_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained()->cascadeOnDelete();
            $table->string('period_month', 7);
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->decimal('closing_balance', 14, 2)->default(0);
            $table->string('status', 20)->default('pending'); // pending|reconciled
            $table->timestamp('reconciled_at')->nullable();
            $table->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('bank_statement_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_statement_id')->constrained()->cascadeOnDelete();
            $table->date('transaction_date');
            $table->string('description');
            $table->decimal('debit', 14, 2)->default(0);
            $table->decimal('credit', 14, 2)->default(0);
            $table->decimal('balance', 14, 2)->default(0);
            $table->string('reference')->nullable();
            $table->boolean('matched')->default(false);
            $table->nullableMorphs('matched_to');
            $table->timestamps();
        });

        // ── Chart of accounts ─────────────────────────────────────────────
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('name');
            $table->string('type', 20); // asset|liability|equity|revenue|expense
            $table->string('sub_type', 40)->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->unique(['printing_press_id', 'code']);
        });

        // ── Journal entries (double-entry) ────────────────────────────────
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('number', 40);
            $table->date('entry_date');
            $table->string('description');
            $table->string('reference')->nullable();
            $table->string('status', 20)->default('posted'); // draft|posted|reversed
            $table->nullableMorphs('source');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('journal_entry_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->decimal('debit', 14, 2)->default(0);
            $table->decimal('credit', 14, 2)->default(0);
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entry_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('bank_statement_lines');
        Schema::dropIfExists('bank_statements');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('vat_transactions');
        Schema::dropIfExists('income_tax_bands');
        Schema::dropIfExists('payroll_lines');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('employees');
    }
};
