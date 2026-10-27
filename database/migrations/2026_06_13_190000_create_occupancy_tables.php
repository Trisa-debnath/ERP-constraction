<?php

use App\Enums\RecordStatus;
use App\Models\Employee;
use App\Models\Site;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occupants', function (Blueprint $table) {
            $table->id();
            $table->string('occupant_code', 80)->unique();
            $table->string('occupant_name', 180);
            $table->string('identity_number', 120)->nullable();
            $table->string('email', 180)->nullable();
            $table->string('contact_number', 50)->nullable();
            $table->string('type', 30)->index();
            $table->string('company_name', 220)->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact_name', 180)->nullable();
            $table->string('emergency_contact_number', 50)->nullable();
            $table->foreignIdFor(Employee::class, 'linked_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignIdFor(Supplier::class, 'linked_supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->unique('linked_employee_id');
        });

        Schema::create('occupancy_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('occupant_id')->constrained('occupants')->cascadeOnDelete();
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->string('allocation_area', 255)->nullable();
            $table->date('allocated_from');
            $table->date('expected_release_date')->nullable();
            $table->date('allocated_to')->nullable();
            $table->string('status', 30)->default('active')->index();
            $table->foreignIdFor(User::class, 'allocated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'ended_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('end_reason')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['occupant_id', 'site_id', 'allocated_from'], 'occupancy_allocation_unique');
            $table->index(['site_id', 'status'], 'occupancy_site_status_idx');
            $table->index(['allocated_from', 'allocated_to'], 'occupancy_date_range_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupancy_allocations');
        Schema::dropIfExists('occupants');
    }
};
