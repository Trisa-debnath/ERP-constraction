<?php

use App\Enums\ApprovalDecision;
use App\Enums\InventoryTransactionType;
use App\Enums\RecordStatus;
use App\Enums\StockAlertStatus;
use App\Enums\StockAlertType;
use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 60)->unique();
            $table->string('description', 500)->nullable();
            $table->string('status', 30)->default(RecordStatus::Active->value);
            $table->timestamps();
        });

        Schema::create('units_of_measure', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('symbol', 30)->unique();
            $table->unsignedTinyInteger('precision_scale')->default(3);
            $table->string('status', 30)->default(RecordStatus::Active->value);
            $table->timestamps();
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('material_code', 80)->unique();
            $table->string('material_name', 220);
            $table->foreignId('category_id')->nullable()->constrained('material_categories')->nullOnDelete();
            $table->foreignId('unit_id')->constrained('units_of_measure');
            $table->quantity('default_reorder_level')->default(0);
            $table->quantity('maximum_stock_level')->nullable();
            $table->decimal('purchase_cost', 18, 4)->default(0);
            $table->text('description')->nullable();
            $table->string('status', 30)->default(RecordStatus::Active->value);
            $table->softDeletes();
            $table->timestamps();
            $table->index('material_name');
            $table->index('category_id');
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_code', 80)->unique();
            $table->string('supplier_name', 220);
            $table->string('contact_person', 180)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 180)->nullable();
            $table->text('address')->nullable();
            $table->string('tax_number', 100)->nullable();
            $table->string('status', 30)->default(RecordStatus::Active->value);
            $table->softDeletes();
            $table->timestamps();
            $table->index('supplier_name');
        });

        Schema::create('site_material_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials');
            $table->quantity('quantity_on_hand')->default(0);
            $table->quantity('quantity_reserved')->default(0);
            $table->quantity('reorder_level')->default(0);
            $table->quantity('maximum_stock_level')->nullable();
            $table->decimal('average_cost', 18, 4)->default(0);
            $table->timestamp('last_transaction_at')->nullable();
            $table->timestamps();
            $table->unique(['store_id', 'material_id']);
            $table->index(['site_id', 'material_id']);
            $table->index(['quantity_on_hand', 'reorder_level']);
        });

        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 100)->unique();
            $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials');
            $table->string('transaction_type', 40)->default(InventoryTransactionType::OpeningBalance->value);
            $table->timestamp('transaction_date');
            $table->quantity('quantity_in')->default(0);
            $table->quantity('quantity_out')->default(0);
            $table->decimal('unit_cost', 18, 4)->nullable();
            $table->money('total_cost', 18, 4)->nullable();
            $table->quantity('balance_before')->default(0);
            $table->quantity('balance_after')->default(0);
            $table->nullableMorphs('reference');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignIdFor(Employee::class)->nullable()->constrained('employees')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->index('store_id');
            $table->index('transaction_date');
            $table->index('material_id');
            $table->index('transaction_type');
        });

        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials');
            $table->string('alert_type', 30)->default(StockAlertType::LowStock->value);
            $table->quantity('quantity_on_hand');
            $table->quantity('threshold_quantity')->nullable();
            $table->string('status', 30)->default(StockAlertStatus::Open->value);
            $table->timestamp('detected_at');
            $table->foreignIdFor(User::class, 'acknowledged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
            $table->index(['store_id', 'material_id', 'status']);
            $table->index(['alert_type', 'status']);
            $table->index('detected_at');
        });

        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_number', 100)->unique();
            $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
            $table->date('adjustment_date');
            $table->string('reason', 255);
            $table->string('status', 30)->default(ApprovalDecision::Pending->value);
            $table->foreignIdFor(User::class, 'requested_by')->constrained('users');
            $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['site_id', 'adjustment_date']);
        });

        Schema::create('stock_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_adjustment_id')->constrained('stock_adjustments')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials');
            $table->quantity('system_quantity');
            $table->quantity('counted_quantity');
            $table->quantity('difference_quantity');
            $table->string('adjustment_type', 40);
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->unique(['stock_adjustment_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustment_items');
        Schema::dropIfExists('stock_adjustments');
        Schema::dropIfExists('stock_alerts');
        Schema::dropIfExists('inventory_transactions');
        Schema::dropIfExists('site_material_stocks');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('units_of_measure');
        Schema::dropIfExists('material_categories');
    }
};
