<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('symbol', 20);
            $table->string('dimension', 30); // length|area|quantity|weight|volume|count
            $table->timestamps();
        });

        Schema::create('unit_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('to_unit_id')->constrained('units')->cascadeOnDelete();
            $table->decimal('factor', 18, 8);
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('service_categories')->nullOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('code', 40)->nullable();
            $table->string('pricing_method', 30); // fixed|per_item|area|area_qty|length|weight|package|variant|page_side|setup_plus|manual
            $table->decimal('rate', 14, 4)->default(0);          // per unit / m2 / meter / kg
            $table->decimal('setup_fee', 14, 2)->default(0);
            $table->decimal('minimum_charge', 14, 2)->default(0);
            $table->decimal('rush_fee', 14, 2)->default(0);
            $table->json('tiers')->nullable();                  // quantity packages: [{min,max,price}]
            $table->foreignId('price_unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->foreignId('measurement_unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->string('approval_policy', 30)->default('none'); // none|manager|customer|both
            $table->boolean('design_required')->default(false);
            $table->foreignId('workflow_template_id')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->unique(['printing_press_id', 'code']);
        });

        Schema::create('service_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('field_type', 20); // text|number|select|file|boolean
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->json('options')->nullable();
            $table->boolean('required')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->json('visibility_rules')->nullable();
            $table->timestamps();
        });

        Schema::create('service_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('price_type', 20)->default('fixed'); // fixed|per_unit|per_sqm
            $table->decimal('amount', 14, 4);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('workflow_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('workflow_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_template_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('sequence');
            $table->string('role_required', 40)->nullable();
            $table->boolean('records_output')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_stages');
        Schema::dropIfExists('workflow_templates');
        Schema::dropIfExists('service_addons');
        Schema::dropIfExists('service_fields');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
        Schema::dropIfExists('unit_conversions');
        Schema::dropIfExists('units');
    }
};
