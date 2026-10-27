<?php

use App\Enums\AttendanceSource;
use App\Enums\AttendanceStatus;
use App\Enums\RecordStatus;
use App\Models\AttendanceRecord;
use App\Models\AttendanceShift;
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
        Schema::create('attendance_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('code', 40)->unique();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('break_minutes')->default(0);
            $table->unsignedSmallInteger('grace_minutes')->default(0);
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Employee::class)->constrained('employees');
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->foreignIdFor(AttendanceShift::class, 'shift_id')->nullable()->constrained('attendance_shifts')->nullOnDelete();
            $table->date('attendance_date');
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();
            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->string('status', 30)->default(AttendanceStatus::Present->value)->index();
            $table->unsignedInteger('working_minutes')->nullable();
            $table->unsignedInteger('overtime_minutes')->default(0);
            $table->string('source', 30)->default(AttendanceSource::Manual->value)->index();
            $table->foreignIdFor(User::class, 'recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'edited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('edit_reason')->nullable();
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['employee_id', 'site_id', 'attendance_date'], 'attendance_employee_site_date_unique');
            $table->index(['site_id', 'attendance_date', 'status'], 'attendance_site_date_status_idx');
            $table->index('attendance_date');
        });

        Schema::create('attendance_change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AttendanceRecord::class)->constrained('attendance_records')->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('old_values');
            $table->json('new_values');
            $table->text('reason');
            $table->dateTime('requested_at');
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('changed_at');

            $table->index('changed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_change_logs');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendance_shifts');
    }
};
