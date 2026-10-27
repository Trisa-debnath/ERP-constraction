<?php

use App\Enums\PayrollStatus;
use App\Models\Labourer;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labour_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Labourer::class, 'labour_id')->constrained('labourers')->cascadeOnDelete();
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->date('work_date');
            $table->boolean('present')->default(true);
            $table->decimal('day_value', 4, 2)->default(1); // 1 = full day, 0.5 = half day
            $table->foreignIdFor(User::class, 'recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['labour_id', 'work_date'], 'labour_attendance_unique');
            $table->index(['site_id', 'work_date'], 'labour_attendance_site_date_idx');
        });

        Schema::create('labour_weekly_payrolls', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_number', 100)->unique();
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->date('week_start'); // Saturday
            $table->date('week_end');   // Friday
            $table->money('total_amount', 18, 2)->default(0);
            $table->string('status', 30)->default(PayrollStatus::Generated->value)->index();
            $table->foreignIdFor(User::class, 'generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();
            $table->unique(['site_id', 'week_start'], 'labour_payroll_site_week_unique');
        });

        Schema::create('labour_weekly_payroll_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained('labour_weekly_payrolls')->cascadeOnDelete();
            $table->foreignIdFor(Labourer::class, 'labour_id')->constrained('labourers');
            $table->decimal('days_present', 5, 2)->default(0);
            $table->decimal('daily_rate', 12, 2)->default(0);
            $table->money('gross_wage', 18, 2)->default(0);
            $table->timestamps();
            $table->index('payroll_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('labour_weekly_payroll_lines');
        Schema::dropIfExists('labour_weekly_payrolls');
        Schema::dropIfExists('labour_attendances');
    }
};
