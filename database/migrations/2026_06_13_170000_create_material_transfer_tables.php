<?php

use App\Enums\MaterialTransferStatus;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('material_transfers')) {
            Schema::create('material_transfers', function (Blueprint $table) {
                $table->id();
                $table->string('transfer_number', 100)->unique();
                $table->foreignIdFor(Site::class, 'source_site_id')->constrained('sites')->cascadeOnDelete();
                $table->foreignId('source_store_id')->constrained('site_stores')->cascadeOnDelete();
                $table->foreignIdFor(Site::class, 'destination_site_id')->constrained('sites')->cascadeOnDelete();
                $table->foreignId('destination_store_id')->constrained('site_stores')->cascadeOnDelete();
                $table->foreignIdFor(User::class, 'requested_by')->constrained('users');
                $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->foreignIdFor(User::class, 'rejected_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('rejected_at')->nullable();
                $table->date('transfer_date')->nullable();
                $table->foreignIdFor(User::class, 'dispatched_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('dispatched_at')->nullable();
                $table->foreignIdFor(User::class, 'received_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('received_at')->nullable();
                $table->foreignIdFor(User::class, 'completed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('completed_at')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->string('status', 50)->default(MaterialTransferStatus::Draft->value);
                $table->text('remarks')->nullable();
                $table->softDeletes();
                $table->timestamps();
                $table->index(['source_site_id', 'status'], 'mtr_source_site_status_idx');
                $table->index(['destination_site_id', 'status'], 'mtr_dest_site_status_idx');
                $table->index('transfer_date');
            });
        }

        if (! Schema::hasTable('material_transfer_items')) {
            Schema::create('material_transfer_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_transfer_id')->constrained('material_transfers')->cascadeOnDelete();
                $table->foreignId('material_id')->constrained('materials');
                $table->quantity('quantity_requested');
                $table->quantity('quantity_approved')->default(0);
                $table->quantity('quantity_dispatched')->default(0);
                $table->quantity('quantity_received')->default(0);
                $table->quantity('quantity_damaged')->default(0);
                $table->quantity('quantity_missing')->default(0);
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['material_transfer_id', 'material_id'], 'mti_transfer_material_unq');
            });
        }

        if (! Schema::hasTable('material_transfer_events')) {
            Schema::create('material_transfer_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_transfer_id')->constrained('material_transfers')->cascadeOnDelete();
                $table->string('event_type', 60)->nullable();
                $table->string('action_token', 120)->nullable()->unique();
                $table->string('from_status', 50)->nullable();
                $table->string('to_status', 50);
                $table->foreignIdFor(User::class, 'action_by')->constrained('users');
                $table->timestamp('action_at');
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->index(['material_transfer_id', 'action_at'], 'mte_transfer_action_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('material_transfer_events');
        Schema::dropIfExists('material_transfer_items');
        Schema::dropIfExists('material_transfers');
    }
};
