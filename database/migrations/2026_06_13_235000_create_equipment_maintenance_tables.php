<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_maintenance_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('plan_name', 180);
            $table->string('maintenance_type', 150);
            $table->string('trigger_type', 40);
            $table->unsignedInteger('interval_days')->nullable();
            $table->decimal('interval_mileage', 14, 2)->nullable();
            $table->decimal('interval_hours', 14, 2)->nullable();
            $table->unsignedInteger('lead_days')->default(7);
            $table->decimal('lead_mileage', 14, 2)->default(100);
            $table->decimal('lead_hours', 14, 2)->default(10);
            $table->date('last_service_date')->nullable();
            $table->decimal('last_service_mileage', 14, 2)->nullable();
            $table->decimal('last_service_hour_meter', 14, 2)->nullable();
            $table->date('next_due_date')->nullable();
            $table->decimal('next_due_mileage', 14, 2)->nullable();
            $table->decimal('next_due_hour_meter', 14, 2)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['equipment_id', 'trigger_type']);
        });

        Schema::create('equipment_maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->string('maintenance_number', 100)->unique();
            $table->foreignId('maintenance_plan_id')->nullable()->constrained('equipment_maintenance_plans')->nullOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('maintenance_type', 150);
            $table->date('service_date')->nullable();
            $table->date('next_service_date')->nullable();
            $table->decimal('current_mileage', 14, 2)->nullable();
            $table->decimal('current_hour_meter', 14, 2)->nullable();
            $table->unsignedInteger('service_interval_days')->nullable();
            $table->decimal('service_interval_mileage', 14, 2)->nullable();
            $table->decimal('service_interval_hours', 14, 2)->nullable();
            $table->decimal('next_service_mileage', 14, 2)->nullable();
            $table->decimal('next_service_hour_meter', 14, 2)->nullable();
            $table->text('maintenance_description');
            $table->decimal('maintenance_cost', 18, 2)->default(0);
            $table->string('technician_vendor_name', 220)->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('approved_at')->nullable();
            $table->string('status', 30)->default('scheduled')->index();
            $table->string('repair_status', 120)->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->text('remarks')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['equipment_id', 'status']);
            $table->index('next_service_date');
        });

        Schema::create('equipment_maintenance_cost_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_record_id')->constrained('equipment_maintenance_records')->cascadeOnDelete();
            $table->string('cost_category', 120)->nullable();
            $table->string('item_name', 180);
            $table->decimal('quantity', 14, 2)->default(1);
            $table->decimal('unit_cost', 18, 2)->default(0);
            $table->decimal('total_cost', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('equipment_maintenance_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_record_id')->constrained('equipment_maintenance_records')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->string('action_type', 60);
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('happened_at');
            $table->timestamps();

            $table->index(['maintenance_record_id', 'happened_at'], 'equip_mtn_hist_record_happened_idx');
        });

        Schema::create('equipment_service_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('maintenance_plan_id')->nullable()->constrained('equipment_maintenance_plans')->nullOnDelete();
            $table->foreignId('maintenance_record_id')->nullable()->constrained('equipment_maintenance_records')->nullOnDelete();
            $table->string('reminder_key', 190)->unique();
            $table->string('reminder_type', 20);
            $table->date('due_date')->nullable();
            $table->decimal('due_mileage', 14, 2)->nullable();
            $table->decimal('due_hour_meter', 14, 2)->nullable();
            $table->boolean('is_triggered')->default(false);
            $table->dateTime('triggered_at')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->dateTime('resolved_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['equipment_id', 'is_resolved']);
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_service_reminders');
        Schema::dropIfExists('equipment_maintenance_histories');
        Schema::dropIfExists('equipment_maintenance_cost_items');
        Schema::dropIfExists('equipment_maintenance_records');
        Schema::dropIfExists('equipment_maintenance_plans');
    }
};
