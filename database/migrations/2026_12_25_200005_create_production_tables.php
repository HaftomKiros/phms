<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_centers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('type', 40)->nullable(); // machine|table|finishing
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('production_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->foreignId('job_ticket_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('workflow_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('number', 40)->nullable();
            $table->string('status', 20)->default('pending'); // pending|scheduled|in_progress|on_hold|completed|cancelled
            $table->decimal('planned_quantity', 14, 4)->default(0);
            $table->decimal('good_quantity', 14, 4)->default(0);
            $table->decimal('rejected_quantity', 14, 4)->default(0);
            $table->foreignId('work_center_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['printing_press_id', 'number']);
        });

        Schema::create('production_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_job_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('sequence');
            $table->string('status', 20)->default('pending'); // pending|in_progress|completed|skipped
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('work_center_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('output_quantity', 14, 4)->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('production_stage_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_stage_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('production_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_job_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_stage_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('good_quantity', 14, 4);
            $table->decimal('rejected_quantity', 14, 4)->default(0);
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('wastage_reasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name')->unique();
            $table->boolean('normal_process')->default(false);
            $table->timestamps();
        });

        Schema::create('quality_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_job_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('pending'); // pending|passed|failed|conditional_pass|re_inspection
            $table->decimal('inspected_quantity', 14, 4)->default(0);
            $table->decimal('passed_quantity', 14, 4)->default(0);
            $table->decimal('rejected_quantity', 14, 4)->default(0);
            $table->string('defect_type', 60)->nullable();
            $table->foreignId('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('rework_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_job_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quality_inspection_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reason');
            $table->string('requested_by', 20)->default('production'); // customer|production
            $table->decimal('extra_material_cost', 14, 2)->default(0);
            $table->decimal('extra_wastage_quantity', 14, 4)->default(0);
            $table->string('status', 20)->default('open'); // open|in_progress|completed
            $table->timestamps();
        });

        Schema::create('job_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('mode', 20)->default('delivery'); // delivery|collection
            $table->decimal('delivered_quantity', 14, 4);
            $table->string('recipient')->nullable();
            $table->string('recipient_contact')->nullable();
            $table->text('delivery_note')->nullable();
            $table->string('pod_path')->nullable();
            $table->foreignId('delivered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_deliveries');
        Schema::dropIfExists('rework_jobs');
        Schema::dropIfExists('quality_inspections');
        Schema::dropIfExists('wastage_reasons');
        Schema::dropIfExists('production_outputs');
        Schema::dropIfExists('production_stage_histories');
        Schema::dropIfExists('production_stages');
        Schema::dropIfExists('production_jobs');
        Schema::dropIfExists('work_centers');
    }
};
