<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('purchase_reorder_requests', 'supplier_id')) {
            Schema::table('purchase_reorder_requests', function (Blueprint $table) {
                $table->foreignId('supplier_id')
                    ->nullable()
                    ->after('store_id')
                    ->constrained('suppliers')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('purchase_reorder_requests', 'supplier_id')) {
            Schema::table('purchase_reorder_requests', function (Blueprint $table) {
                $table->dropConstrainedForeignId('supplier_id');
            });
        }
    }
};
