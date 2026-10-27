<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->decimal('service_interval_mileage', 14, 2)->nullable()->after('current_hour_meter');
            $table->decimal('service_interval_hours', 14, 2)->nullable()->after('service_interval_mileage');
            $table->date('next_service_date')->nullable()->after('service_interval_hours');
            $table->date('purchase_date')->nullable()->after('next_service_date');
            $table->decimal('purchase_cost', 18, 2)->nullable()->after('purchase_date');
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropColumn([
                'service_interval_mileage',
                'service_interval_hours',
                'next_service_date',
                'purchase_date',
                'purchase_cost',
            ]);
        });
    }
};
