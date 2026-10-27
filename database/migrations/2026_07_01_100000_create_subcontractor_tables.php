<?php

use App\Enums\RecordStatus;
use App\Enums\SubcontractorContractStatus;
use App\Enums\SubcontractorType;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subcontractors', function (Blueprint $table) {
            $table->id();
            $table->string('subcontractor_code', 80)->unique();
            $table->string('name', 200);
            $table->string('type', 30)->default(SubcontractorType::Individual->value)->index();
            $table->string('contact_person', 180)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 180)->nullable();
            $table->text('address')->nullable();
            $table->string('kra_pin', 60)->nullable();
            $table->string('id_passport_no', 80)->nullable();
            $table->boolean('is_vat_registered')->default(false);
            $table->string('status', 30)->default(RecordStatus::Active->value)->index();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('subcontractor_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 100)->unique();
            $table->foreignId('subcontractor_id')->constrained('subcontractors')->cascadeOnDelete();
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->string('title', 200);
            $table->text('scope_description')->nullable();
            $table->money('contract_value', 18, 2)->default(0);
            $table->decimal('retention_percent', 5, 2)->default(10);
            $table->decimal('withholding_percent', 5, 2)->default(3);
            $table->money('advance_amount', 18, 2)->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('retention_release_date')->nullable();
            $table->string('status', 40)->default(SubcontractorContractStatus::Draft->value)->index();
            $table->text('remarks')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['subcontractor_id', 'status'], 'subcontractor_contract_status_idx');
            $table->index(['site_id', 'status'], 'subcontractor_contract_site_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subcontractor_contracts');
        Schema::dropIfExists('subcontractors');
    }
};
