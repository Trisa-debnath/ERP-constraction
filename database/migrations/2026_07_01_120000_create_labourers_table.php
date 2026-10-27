<?php

use App\Enums\LabourSkillType;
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
        Schema::create('labourers', function (Blueprint $table) {
            $table->id();
            $table->string('labour_code', 80)->unique();
            $table->string('name', 180);
            $table->string('id_no', 80)->nullable();
            $table->string('kra_pin', 60)->nullable();
            $table->string('profession', 120)->nullable();
            $table->string('skill_type', 20)->default(LabourSkillType::Unskilled->value)->index();
            $table->string('phone', 50)->nullable();
            $table->decimal('daily_rate', 12, 2)->default(0);
            $table->foreignIdFor(Site::class, 'assigned_site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['assigned_site_id', 'status'], 'labourers_site_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('labourers');
    }
};
