<?php

use App\Enums\ProgressReportPeriodType;
use App\Enums\ProgressReportStatus;
use App\Models\Employee;
use App\Models\ProgressReport;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Site::class)->constrained('sites')->cascadeOnDelete();
            $table->string('report_number', 80)->unique();
            $table->uuid('report_family_uuid');
            $table->unsignedInteger('revision_number')->default(1);
            $table->foreignIdFor(ProgressReport::class, 'revision_of_id')->nullable()->constrained('progress_reports')->nullOnDelete();
            $table->string('active_revision_key', 150)->nullable()->unique();
            $table->string('period_type', 20)->default(ProgressReportPeriodType::Daily->value);
            $table->date('report_date');
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->foreignIdFor(User::class, 'supervisor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(Employee::class, 'supervisor_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->text('work_completed')->nullable();
            $table->text('work_in_progress')->nullable();
            $table->unsignedInteger('workforce_count')->nullable();
            $table->text('remarks')->nullable();
            $table->text('issues')->nullable();
            $table->text('summary')->nullable();
            $table->decimal('progress_percentage', 5, 2)->nullable();
            $table->text('key_achievements')->nullable();
            $table->text('outstanding_issues')->nullable();
            $table->text('next_week_plan')->nullable();
            $table->text('completion_analysis')->nullable();
            $table->text('resource_utilization')->nullable();
            $table->text('milestones')->nullable();
            $table->text('delays')->nullable();
            $table->text('risks')->nullable();
            $table->string('status', 30)->default(ProgressReportStatus::Draft->value);
            $table->foreignIdFor(User::class, 'submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('submitted_at')->nullable();
            $table->foreignIdFor(User::class, 'reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('reviewed_at')->nullable();
            $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('approved_at')->nullable();
            $table->foreignIdFor(User::class, 'returned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('returned_at')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['site_id', 'period_type', 'report_date']);
            $table->index(['status', 'period_type']);
            $table->index(['report_family_uuid', 'revision_number']);
        });

        Schema::create('progress_report_work_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ProgressReport::class)->constrained('progress_reports')->cascadeOnDelete();
            $table->string('activity_name', 255);
            $table->string('location_or_area', 255)->nullable();
            $table->decimal('planned_quantity', 14, 3)->nullable();
            $table->decimal('completed_quantity', 14, 3)->nullable();
            $table->string('unit', 40)->nullable();
            $table->decimal('completion_percentage', 5, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('progress_report_issue_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ProgressReport::class)->constrained('progress_reports')->cascadeOnDelete();
            $table->string('title', 255);
            $table->string('location_or_area', 255)->nullable();
            $table->text('impact_summary')->nullable();
            $table->text('resolution_plan')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('progress_report_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ProgressReport::class)->constrained('progress_reports')->cascadeOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->string('action', 60);
            $table->text('remarks')->nullable();
            $table->json('metadata')->nullable();
            $table->foreignIdFor(User::class, 'acted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('acted_at');
            $table->timestamps();

            $table->index(['progress_report_id', 'acted_at'], 'pr_status_histories_report_acted_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_report_status_histories');
        Schema::dropIfExists('progress_report_issue_items');
        Schema::dropIfExists('progress_report_work_items');
        Schema::dropIfExists('progress_reports');
    }
};
