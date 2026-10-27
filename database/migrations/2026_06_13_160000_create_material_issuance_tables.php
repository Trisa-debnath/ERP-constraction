<?php

use App\Enums\ApprovalDecision;
use App\Enums\MaterialIssueStatus;
use App\Models\Attachment;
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
        if (! Schema::hasTable('material_issue_requests')) {
            Schema::create('material_issue_requests', function (Blueprint $table) {
                $table->id();
                $table->string('issue_request_number', 100)->unique();
                $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
                $table->foreignId('store_id')->constrained('site_stores')->cascadeOnDelete();
                $table->foreignIdFor(User::class, 'requested_by')->constrained('users');
                $table->foreignIdFor(Employee::class, 'requested_for_employee_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->string('receiver_name', 180)->nullable();
                $table->text('purpose_of_use');
                $table->string('site_manager_approval_status', 30)->default(ApprovalDecision::Pending->value);
                $table->foreignIdFor(User::class, 'site_manager_approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('site_manager_approved_at')->nullable();
                $table->text('site_manager_remarks')->nullable();
                $table->string('office_admin_confirmation_status', 30)->default(ApprovalDecision::Pending->value);
                $table->foreignIdFor(User::class, 'office_admin_confirmed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('office_admin_confirmed_at')->nullable();
                $table->text('office_admin_remarks')->nullable();
                $table->string('confirmation_receipt_number', 100)->nullable()->unique();
                $table->date('issue_date')->nullable();
                $table->string('status', 50)->default(MaterialIssueStatus::Draft->value);
                $table->timestamp('submitted_at')->nullable();
                $table->foreignIdFor(User::class, 'issued_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('issued_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->text('remarks')->nullable();
                $table->softDeletes();
                $table->timestamps();
                $table->index(['site_id', 'status'], 'mir_site_status_idx');
                $table->index('issue_date');
            });
        }

        if (! Schema::hasTable('material_issue_items')) {
            Schema::create('material_issue_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_issue_request_id')->constrained('material_issue_requests')->cascadeOnDelete();
                $table->foreignId('material_id')->constrained('materials');
                $table->quantity('quantity_requested');
                $table->quantity('quantity_approved')->default(0);
                $table->quantity('quantity_confirmed')->default(0);
                $table->quantity('quantity_issued')->default(0);
                $table->quantity('quantity_returned_total')->default(0);
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['material_issue_request_id', 'material_id'], 'mii_request_material_unq');
            });
        }

        if (! Schema::hasTable('material_issue_receipts')) {
            Schema::create('material_issue_receipts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_issue_request_id')->unique()->constrained('material_issue_requests')->cascadeOnDelete();
                $table->string('receipt_number', 100)->unique();
                $table->date('issue_date');
                $table->string('receiver_name', 180);
                $table->foreignIdFor(Employee::class, 'receiver_employee_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->foreignIdFor(User::class, 'issued_by')->constrained('users');
                $table->foreignIdFor(User::class, 'confirmed_by')->constrained('users');
                $table->foreignIdFor(Attachment::class, 'receiver_signature_attachment_id')->nullable()->constrained('attachments')->nullOnDelete();
                $table->text('remarks')->nullable();
                $table->timestamp('printed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('material_issue_returns')) {
            Schema::create('material_issue_returns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_issue_request_id')->constrained('material_issue_requests')->cascadeOnDelete();
                $table->string('return_number', 100)->unique();
                $table->date('return_date');
                $table->foreignIdFor(User::class, 'returned_by')->constrained('users');
                $table->foreignIdFor(User::class, 'received_by')->constrained('users');
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->index(['material_issue_request_id', 'return_date'], 'mir_returns_req_date_idx');
            });
        }

        if (! Schema::hasTable('material_issue_return_items')) {
            Schema::create('material_issue_return_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('material_issue_return_id')->constrained('material_issue_returns')->cascadeOnDelete();
                $table->foreignId('material_issue_item_id')->constrained('material_issue_items')->cascadeOnDelete();
                $table->foreignId('material_id')->constrained('materials');
                $table->quantity('quantity_returned');
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->unique(['material_issue_return_id', 'material_id'], 'miri_return_material_unq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('material_issue_return_items');
        Schema::dropIfExists('material_issue_returns');
        Schema::dropIfExists('material_issue_receipts');
        Schema::dropIfExists('material_issue_items');
        Schema::dropIfExists('material_issue_requests');
    }
};
