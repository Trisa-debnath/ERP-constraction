<?php

use App\Enums\PurchaseRequestStatus;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('purchase_reorder_requests')) {
            Schema::create('purchase_reorder_requests', function (Blueprint $table) {
                $table->id();
                $table->string('reorder_number', 100)->unique();
                $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
                $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
                $table->date('required_date')->nullable();
                $table->foreignIdFor(User::class, 'requested_by')->constrained('users');
                $table->foreignIdFor(User::class, 'authorized_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('authorized_at')->nullable();
                $table->string('status', 40)->default(PurchaseRequestStatus::Draft->value);
                $table->text('remarks')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('purchased_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
                $table->index(['site_id', 'status'], 'prr_site_status_idx');
                $table->index('required_date');
            });
        }

        if (! Schema::hasTable('purchase_reorder_items')) {
            Schema::create('purchase_reorder_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('purchase_reorder_request_id')->constrained('purchase_reorder_requests')->cascadeOnDelete();
                $table->foreignId('material_id')->constrained('materials');
                $table->quantity('current_stock');
                $table->quantity('reorder_level');
                $table->quantity('requested_quantity');
                $table->decimal('estimated_unit_cost', 18, 4)->nullable();
                $table->quantity('approved_quantity')->nullable();
                $table->quantity('accepted_quantity_total')->default(0);
                $table->quantity('rejected_quantity_total')->default(0);
                $table->quantity('damaged_quantity_total')->default(0);
                $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['purchase_reorder_request_id', 'material_id'], 'pri_request_material_unq');
            });
        }

        if (! Schema::hasTable('purchase_receipts')) {
            Schema::create('purchase_receipts', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_number', 100)->unique();
                $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
                $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
                $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
                $table->foreignId('purchase_request_id')->nullable()->constrained('purchase_reorder_requests')->nullOnDelete();
                $table->string('supplier_reference', 120)->nullable();
                $table->string('supplier_invoice_number', 120)->nullable();
                $table->string('idempotency_key', 120)->nullable()->unique();
                $table->date('received_date');
                $table->foreignIdFor(User::class, 'received_by')->constrained('users');
                $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->index('supplier_id');
                $table->index('purchase_request_id');
            });
        }

        if (! Schema::hasTable('purchase_receipt_items')) {
            Schema::create('purchase_receipt_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('purchase_receipt_id')->constrained('purchase_receipts')->cascadeOnDelete();
                $table->foreignId('purchase_reorder_item_id')->nullable()->constrained('purchase_reorder_items')->nullOnDelete();
                $table->foreignId('material_id')->constrained('materials');
                $table->quantity('accepted_quantity')->default(0);
                $table->quantity('rejected_quantity')->default(0);
                $table->quantity('damaged_quantity')->default(0);
                $table->decimal('actual_unit_cost', 18, 4)->default(0);
                $table->money('total_cost', 18, 4)->default(0);
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['purchase_receipt_id', 'material_id'], 'prci_receipt_material_unq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_receipt_items');
        Schema::dropIfExists('purchase_receipts');
        Schema::dropIfExists('purchase_reorder_items');
        Schema::dropIfExists('purchase_reorder_requests');
    }
};
