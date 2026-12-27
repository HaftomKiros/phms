<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->string('title');
            $table->text('brief')->nullable();
            $table->string('status', 30)->default('waiting'); // waiting|assigned|in_design|internal_review|customer_review|revision_requested|approved|rejected|cancelled
            $table->unsignedTinyInteger('revision_count')->default(0);
            $table->date('due_date')->nullable();
            $table->string('priority', 20)->default('normal');
            $table->timestamps();
        });

        Schema::create('design_task_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('design_task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('design_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_press_id')->constrained()->cascadeOnDelete();
            $table->foreignId('design_task_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('current_version_no')->default(0);
            $table->boolean('approved_version_id')->nullable();
            $table->timestamps();
        });

        Schema::create('design_file_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('design_file_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_no');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->string('checksum', 64)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['design_file_id', 'version_no']);
        });

        Schema::create('design_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('design_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('design_file_version_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->boolean('internal')->default(false);
            $table->timestamps();
        });

        Schema::create('design_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('design_file_version_id')->constrained()->cascadeOnDelete();
            $table->string('decision', 20); // approved|revision_requested|rejected
            $table->string('approver_type', 20)->default('manager'); // manager|customer
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_approvals');
        Schema::dropIfExists('design_comments');
        Schema::dropIfExists('design_file_versions');
        Schema::dropIfExists('design_files');
        Schema::dropIfExists('design_task_assignments');
        Schema::dropIfExists('design_tasks');
    }
};
