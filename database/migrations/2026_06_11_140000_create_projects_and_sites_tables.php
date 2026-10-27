<?php

use App\Enums\ProjectStatus;
use App\Enums\RecordStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code', 80)->unique();
            $table->string('project_name', 220);
            $table->text('project_description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('expected_end_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->money('estimated_budget')->nullable();
            $table->string('status', 30)->default(ProjectStatus::Planning->value);
            $table->foreignIdFor(User::class, 'project_manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
            $table->index('status');
        });

        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->string('site_code', 80)->unique();
            $table->string('site_name', 220);
            $table->text('site_description')->nullable();
            $table->text('site_address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->date('start_date')->nullable();
            $table->date('expected_end_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->money('estimated_budget')->nullable();
            $table->string('status', 30)->default(ProjectStatus::Planning->value);
            $table->foreignIdFor(User::class, 'assigned_site_manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['status', 'is_active']);
            $table->index(['latitude', 'longitude']);
        });

        Schema::create('user_site_access', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained('users');
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignIdFor(Role::class)->nullable()->constrained('roles')->nullOnDelete();
            $table->boolean('can_view_all_site_data')->default(true);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->foreignIdFor(User::class, 'assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'site_id', 'role_id']);
            $table->index('site_id');
        });

        Schema::create('site_manager_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'manager_user_id')->constrained('users');
            $table->date('assigned_from');
            $table->date('assigned_to')->nullable();
            $table->foreignIdFor(User::class, 'assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['site_id', 'assigned_from']);
        });

        Schema::create('site_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->text('remarks')->nullable();
            $table->foreignIdFor(User::class, 'changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['site_id', 'created_at']);
        });

        Schema::create('site_stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->string('store_code', 80);
            $table->string('store_name', 180);
            $table->string('location_description', 500)->nullable();
            $table->foreignIdFor(User::class, 'manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default(RecordStatus::Active->value);
            $table->softDeletes();
            $table->timestamps();
            $table->unique(['site_id', 'store_code']);
            $table->index('site_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_stores');
        Schema::dropIfExists('site_status_histories');
        Schema::dropIfExists('site_manager_assignments');
        Schema::dropIfExists('user_site_access');
        Schema::dropIfExists('sites');
        Schema::dropIfExists('projects');
    }
};
