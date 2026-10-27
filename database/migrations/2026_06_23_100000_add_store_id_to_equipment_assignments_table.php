<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_assignments', function (Blueprint $table) {
            $table->foreignId('store_id')
                ->nullable()
                ->after('site_id')
                ->constrained('site_stores')
                ->nullOnDelete();

            $table->index(['site_id', 'store_id', 'assigned_to'], 'equipment_assignments_site_store_idx');
        });
    }

    public function down(): void
    {
        Schema::table('equipment_assignments', function (Blueprint $table) {
            $table->dropIndex('equipment_assignments_site_store_idx');
            $table->dropConstrainedForeignId('store_id');
        });
    }
};
