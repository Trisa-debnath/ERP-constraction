<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 60)->unique();
            $table->string('description', 500)->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_code', 80)->unique();
            $table->string('equipment_name', 220);
            $table->string('equipment_type', 120)->nullable();
            $table->foreignId('category_id')->nullable()->constrained('equipment_categories')->nullOnDelete();
            $table->string('brand', 120)->nullable();
            $table->string('model', 120)->nullable();
            $table->string('serial_number', 150)->nullable();
            $table->string('registration_number', 150)->nullable()->index();
            $table->foreignId('assigned_site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('current_location')->nullable();
            $table->string('ownership_type', 40)->default('owned')->index();
            $table->string('owner_name', 220)->nullable();
            $table->string('working_status', 40)->default('available')->index();
            $table->string('condition_status', 40)->default('good')->index();
            $table->string('meter_type', 20)->default('none');
            $table->decimal('current_mileage', 14, 2)->default(0);
            $table->decimal('current_hour_meter', 14, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('equipment_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->dateTime('assigned_from');
            $table->dateTime('assigned_to')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('start_mileage', 14, 2)->nullable();
            $table->decimal('end_mileage', 14, 2)->nullable();
            $table->decimal('start_hour_meter', 14, 2)->nullable();
            $table->decimal('end_hour_meter', 14, 2)->nullable();
            $table->string('condition_on_assignment', 40)->nullable();
            $table->string('condition_on_return', 40)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->unique(['equipment_id', 'site_id', 'assigned_from'], 'equipment_assignment_unique');
            $table->index(['site_id', 'assigned_to']);
        });

        Schema::create('equipment_meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('reading_at');
            $table->decimal('mileage_reading', 14, 2)->nullable();
            $table->decimal('hour_meter_reading', 14, 2)->nullable();
            $table->string('location_snapshot')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['equipment_id', 'reading_at']);
        });

        Schema::create('equipment_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('store_id')->nullable()->constrained('site_stores')->nullOnDelete();
            $table->foreignId('equipment_assignment_id')->nullable()->constrained('equipment_assignments')->nullOnDelete();
            $table->foreignId('equipment_meter_reading_id')->nullable()->constrained('equipment_meter_readings')->nullOnDelete();
            $table->string('action_type', 50);
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40)->nullable();
            $table->string('from_condition', 40)->nullable();
            $table->string('to_condition', 40)->nullable();
            $table->string('location_snapshot')->nullable();
            $table->decimal('mileage_snapshot', 14, 2)->nullable();
            $table->decimal('hour_meter_snapshot', 14, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('changed_at');
            $table->timestamps();

            $table->index(['equipment_id', 'changed_at']);
            $table->index(['action_type', 'to_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_status_histories');
        Schema::dropIfExists('equipment_meter_readings');
        Schema::dropIfExists('equipment_assignments');
        Schema::dropIfExists('equipment');
        Schema::dropIfExists('equipment_categories');
    }
};
