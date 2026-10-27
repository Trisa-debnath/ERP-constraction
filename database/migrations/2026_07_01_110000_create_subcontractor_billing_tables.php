<?php

use App\Enums\PaymentCertificateStatus;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\SubcontractorPaymentCertificate;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subcontractor_advances', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(SubcontractorContract::class, 'contract_id')->constrained('subcontractor_contracts')->cascadeOnDelete();
            $table->money('amount', 18, 2)->default(0);
            $table->date('advance_date')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('contract_id');
        });

        Schema::create('subcontractor_payment_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_number', 100)->unique();
            $table->foreignIdFor(SubcontractorContract::class, 'contract_id')->constrained('subcontractor_contracts')->cascadeOnDelete();
            $table->foreignIdFor(Subcontractor::class, 'subcontractor_id')->constrained('subcontractors');
            $table->foreignIdFor(Site::class)->constrained('sites');
            $table->date('period_from')->nullable();
            $table->date('period_to')->nullable();
            $table->decimal('work_done_percent', 5, 2)->default(0);
            $table->decimal('previous_percent', 5, 2)->default(0);
            $table->money('gross_work_value', 18, 2)->default(0);
            $table->decimal('retention_percent', 5, 2)->default(0);
            $table->money('retention_amount', 18, 2)->default(0);
            $table->money('advance_recovery', 18, 2)->default(0);
            $table->money('previous_payments', 18, 2)->default(0);
            $table->money('amount_before_tax', 18, 2)->default(0);
            $table->decimal('withholding_percent', 5, 2)->default(0);
            $table->money('withholding_amount', 18, 2)->default(0);
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->money('vat_amount', 18, 2)->default(0);
            $table->money('net_payable', 18, 2)->default(0);
            $table->string('status', 40)->default(PaymentCertificateStatus::Draft->value)->index();
            $table->text('remarks')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['contract_id', 'status'], 'spc_contract_status_idx');
        });

        Schema::create('subcontractor_retention_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(SubcontractorContract::class, 'contract_id')->constrained('subcontractor_contracts')->cascadeOnDelete();
            $table->foreignIdFor(SubcontractorPaymentCertificate::class, 'certificate_id')->nullable()->constrained('subcontractor_payment_certificates')->nullOnDelete();
            $table->money('amount', 18, 2)->default(0);
            $table->string('type', 20)->default('held'); // held | released
            $table->string('status', 20)->default('held'); // held | released
            $table->date('release_due_date')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['contract_id', 'status'], 'srl_contract_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subcontractor_retention_ledger');
        Schema::dropIfExists('subcontractor_payment_certificates');
        Schema::dropIfExists('subcontractor_advances');
    }
};
