<?php

use App\Enums\ApprovalRequestStatus;
use App\Enums\ApprovalRequestStepStatus;
use App\Enums\ApprovalStepApproverType;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('code', 100)->unique();
            $table->string('applies_to_type', 120);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('allow_self_approval')->default(false);
            $table->timestamps();
        });

        Schema::create('approval_workflow_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('approval_workflows')->cascadeOnDelete();
            $table->unsignedInteger('step_order');
            $table->string('step_name', 180);
            $table->string('approver_type', 30)->default(ApprovalStepApproverType::Role->value);
            $table->foreignIdFor(Role::class, 'role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(Permission::class, 'required_permission_id')->nullable()->constrained('permissions')->nullOnDelete();
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('can_reject')->default(true);
            $table->boolean('can_return')->default(false);
            $table->timestamps();
            $table->unique(['workflow_id', 'step_order']);
        });

        Schema::create('approval_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('approval_workflows');
            $table->string('request_number', 100)->unique();
            $table->nullableMorphs('approvable');
            $table->foreignIdFor(Site::class)->nullable()->constrained('sites')->nullOnDelete();
            $table->string('title', 255);
            $table->text('summary')->nullable();
            $table->json('payload')->nullable();
            $table->unsignedInteger('current_step_order')->nullable();
            $table->unsignedBigInteger('current_request_step_id')->nullable();
            $table->string('status', 30)->default(ApprovalRequestStatus::Draft->value);
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->foreignIdFor(User::class, 'submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['workflow_id', 'status']);
        });

        Schema::create('request_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_request_id')->constrained('approval_instances')->cascadeOnDelete();
            $table->foreignId('workflow_step_id')->constrained('approval_workflow_steps')->cascadeOnDelete();
            $table->unsignedInteger('step_order');
            $table->string('step_name', 180);
            $table->string('approver_type', 30)->default(ApprovalStepApproverType::Role->value);
            $table->foreignIdFor(Role::class, 'role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(Permission::class, 'required_permission_id')->nullable()->constrained('permissions')->nullOnDelete();
            $table->boolean('can_reject')->default(true);
            $table->boolean('can_return')->default(false);
            $table->boolean('is_mandatory')->default(true);
            $table->string('status', 30)->default(ApprovalRequestStepStatus::Pending->value);
            $table->foreignIdFor(User::class, 'acted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['approval_request_id', 'step_order']);
            $table->index(['status', 'step_order']);
        });

        Schema::table('approval_instances', function (Blueprint $table) {
            $table->foreign('current_request_step_id')
                ->references('id')
                ->on('request_steps')
                ->nullOnDelete();
        });

        Schema::create('approval_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_request_id')->constrained('approval_instances')->cascadeOnDelete();
            $table->foreignId('request_step_id')->nullable()->constrained('request_steps')->nullOnDelete();
            $table->foreignId('workflow_step_id')->nullable()->constrained('approval_workflow_steps')->nullOnDelete();
            $table->foreignIdFor(User::class, 'action_by')->constrained('users');
            $table->string('decision', 30);
            $table->text('remarks')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('action_at');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['approval_request_id', 'action_at']);
            $table->index('action_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_actions');
        Schema::table('approval_instances', function (Blueprint $table) {
            $table->dropForeign(['current_request_step_id']);
        });
        Schema::dropIfExists('request_steps');
        Schema::dropIfExists('approval_instances');
        Schema::dropIfExists('approval_workflow_steps');
        Schema::dropIfExists('approval_workflows');
    }
};
