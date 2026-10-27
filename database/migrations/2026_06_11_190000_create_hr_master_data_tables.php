<?php

use App\Enums\RecordStatus;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 60)->unique();
            $table->string('description', 500)->nullable();
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->timestamps();
        });

        Schema::create('designations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('name', 150);
            $table->string('code', 60);
            $table->string('description', 500)->nullable();
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->timestamps();
            $table->unique(['department_id', 'code'], 'designations_department_code_unique');
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->nullable()->constrained('users')->nullOnDelete();
            $table->string('employee_number', 80)->unique();
            $table->string('name', 180);
            $table->string('email', 180)->nullable();
            $table->string('phone', 50)->nullable();
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignIdFor(Site::class, 'assigned_site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->text('address')->nullable();
            $table->string('emergency_contact_name', 180)->nullable();
            $table->string('emergency_contact_phone', 50)->nullable();
            $table->date('join_date')->nullable();
            $table->date('leaving_date')->nullable();
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->unique('user_id');
            $table->index(['department_id', 'designation_id'], 'employees_department_designation_idx');
        });

        Schema::create('employee_site_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->date('assigned_from');
            $table->date('assigned_to')->nullable();
            $table->boolean('is_primary')->default(true);
            $table->foreignIdFor(User::class, 'assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'site_id', 'assigned_from'], 'employee_site_assignment_unique');
            $table->index(['employee_id', 'is_primary'], 'employee_site_primary_idx');
            $table->index(['site_id', 'assigned_to'], 'employee_site_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_site_assignments');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('designations');
        Schema::dropIfExists('departments');
    }
};
