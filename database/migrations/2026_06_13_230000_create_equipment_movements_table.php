<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_movements', function (Blueprint $table) {
            $table->id();
            $table->string('movement_number', 100)->unique();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->string('movement_type', 30)->default('dispatch');
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('source_site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('destination_site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->date('movement_date');
            $table->time('movement_time');
            $table->decimal('mileage_reading', 14, 2)->nullable();
            $table->decimal('hour_meter_reading', 14, 2)->nullable();
            $table->string('machine_condition', 40);
            $table->string('working_status', 40);
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('dispatched_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('approved_at')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status', 40)->default('draft')->index();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('received_at')->nullable();
            $table->decimal('receipt_mileage_reading', 14, 2)->nullable();
            $table->decimal('receipt_hour_meter_reading', 14, 2)->nullable();
            $table->string('receipt_condition', 40)->nullable();
            $table->string('receipt_working_status', 40)->nullable();
            $table->string('receipt_location')->nullable();
            $table->text('discrepancy_notes')->nullable();
            $table->json('discrepancy_data')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['equipment_id', 'movement_date']);
            $table->index(['source_site_id', 'destination_site_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_movements');
    }
};
