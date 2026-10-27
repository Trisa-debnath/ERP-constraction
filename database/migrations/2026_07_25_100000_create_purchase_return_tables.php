<?php

use App\Enums\PurchaseReturnStatus;
use App\Models\PurchaseReceipt;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('purchase_returns')) {
            Schema::create('purchase_returns', function (Blueprint $table) {
                $table->id();
                $table->string('return_number', 100)->unique();
                $table->foreignId('purchase_receipt_id')->constrained('purchase_receipts')->cascadeOnDelete();
                $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
                $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
                $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
                $table->foreignIdFor(User::class, 'requested_by')->constrained('users');
                $table->string('status', 50)->default(PurchaseReturnStatus::Draft->value);
                $table->text('remarks')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->foreignIdFor(User::class, 'completed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('completed_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
                $table->index(['site_id', 'status'], 'prtn_site_status_idx');
            });
        }

        if (! Schema::hasTable('purchase_return_items')) {
            Schema::create('purchase_return_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('purchase_return_id')->constrained('purchase_returns')->cascadeOnDelete();
                $table->foreignId('purchase_receipt_item_id')->constrained('purchase_receipt_items')->cascadeOnDelete();
                $table->foreignId('material_id')->constrained('materials');
                $table->quantity('quantity_returned');
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['purchase_return_id', 'material_id'], 'prti_return_material_unq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_return_items');
        Schema::dropIfExists('purchase_returns');
    }
};
