<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sku', 60);
            $table->string('name');
            $table->string('material_type', 40)->default('raw'); // raw|consumable|finished|semi|remnant
            $table->string('base_unit', 20);
            $table->string('dimension', 30)->nullable();          // length|area|quantity|weight|volume|count
            $table->decimal('reorder_level', 14, 4)->default(0);
            $table->decimal('average_cost', 14, 4)->default(0);
            $table->string('preferred_supplier_id')->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['printing_press_id', 'sku']);
        });

        Schema::create('stock_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 16, 4)->default(0);
            $table->decimal('reserved_quantity', 16, 4)->default(0);
            $table->timestamps();
            $table->unique(['inventory_item_id', 'warehouse_id']);
        });

        Schema::create('wastage_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_job_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('production_stage_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('inventory_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reason_code', 60)->nullable();
            $table->decimal('expected_wastage_quantity', 14, 4)->default(0);
            $table->decimal('wasted_quantity', 14, 4);
            $table->string('unit', 20);
            $table->decimal('unit_cost', 14, 4)->default(0);
            $table->decimal('wastage_cost', 14, 2)->default(0);
            $table->string('category', 20)->default('abnormal'); // normal|abnormal
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('approved')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('evidence_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->foreignId('to_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->string('type', 30); // opening|receipt|issue|consumption|return|transfer|adjustment|wastage|supplier_return
            $table->decimal('quantity', 16, 4);
            $table->string('unit', 20)->nullable();
            $table->decimal('unit_cost', 14, 4)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->nullableMorphs('source');   // purchase order, production job, wastage record...
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reversal_of')->nullable()->constrained('stock_movements')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['printing_press_id', 'inventory_item_id']);
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('payment_terms', 60)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->string('number', 40);
            $table->string('status', 20)->default('draft'); // draft|approved|partially_received|received|cancelled
            $table->date('expected_date')->nullable();
            $table->decimal('total', 14, 2)->default(0);
            $table->timestamps();
            $table->unique(['printing_press_id', 'number']);
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 14, 4);
            $table->decimal('unit_cost', 14, 4);
            $table->decimal('received_quantity', 14, 4)->default(0);
            $table->timestamps();
        });

        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->string('number', 40)->nullable();
            $table->string('status', 20)->default('posted');
            $table->text('discrepancy_note')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goods_receipt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_order_item_id')->constrained('purchase_order_items')->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->decimal('received_quantity', 14, 4);
            $table->decimal('damaged_quantity', 14, 4)->default(0);
            $table->decimal('unit_cost', 14, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('wastage_records');
        Schema::dropIfExists('stock_balances');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('inventory_categories');
    }
};
