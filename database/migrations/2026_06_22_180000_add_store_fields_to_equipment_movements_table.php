<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_movements', function (Blueprint $table) {
            $table->foreignId('source_store_id')
                ->nullable()
                ->after('source_site_id')
                ->constrained('site_stores')
                ->nullOnDelete();
            $table->foreignId('destination_store_id')
                ->nullable()
                ->after('destination_site_id')
                ->constrained('site_stores')
                ->nullOnDelete();

            $table->index(['source_store_id', 'destination_store_id'], 'eq_movements_store_idx');
        });
    }

    public function down(): void
    {
        Schema::table('equipment_movements', function (Blueprint $table) {
            $table->dropIndex('eq_movements_store_idx');
            $table->dropConstrainedForeignId('source_store_id');
            $table->dropConstrainedForeignId('destination_store_id');
        });
    }
};
