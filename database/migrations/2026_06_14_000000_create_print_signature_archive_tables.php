<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_signatures', function (Blueprint $table) {
            $table->id();
            $table->string('signable_type', 120);
            $table->unsignedBigInteger('signable_id');
            $table->string('signature_role', 100);
            $table->string('signature_mode', 40)->default('physical_placeholder');
            $table->foreignId('signed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('signer_name', 180);
            $table->text('typed_acknowledgement')->nullable();
            $table->foreignId('signature_attachment_id')->nullable()->constrained('attachments')->nullOnDelete();
            $table->char('signature_hash', 64)->nullable();
            $table->json('metadata')->nullable();
            $table->dateTime('signed_at');
            $table->string('ip_address', 45)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['signable_type', 'signable_id'], 'digital_signatures_signable_index');
            $table->index('signed_by');
        });

        Schema::create('printable_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('printable_type', 120);
            $table->unsignedBigInteger('printable_id');
            $table->string('document_number', 100);
            $table->string('title');
            $table->string('template_code', 100);
            $table->string('template_version', 50)->default('v1');
            $table->string('generated_file_disk', 80)->default(config('construction.storage.private_disk', 'private'));
            $table->string('generated_file_path', 1000)->nullable();
            $table->char('generated_file_hash', 64)->nullable();
            $table->json('source_snapshot')->nullable();
            $table->char('source_snapshot_hash', 64)->nullable();
            $table->foreignId('generated_by')->constrained('users')->cascadeOnDelete();
            $table->dateTime('generated_at');
            $table->unsignedInteger('print_count')->default(0);
            $table->dateTime('last_printed_at')->nullable();
            $table->string('archive_status', 40)->default('pending');
            $table->dateTime('finalized_at')->nullable();
            $table->timestamps();

            $table->index(['printable_type', 'printable_id'], 'printable_documents_owner_index');
            $table->index(['site_id', 'generated_at'], 'printable_documents_site_generated_index');
            $table->index(['template_code', 'archive_status'], 'printable_documents_template_archive_index');
        });

        Schema::create('print_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printable_document_id')->constrained('printable_documents')->cascadeOnDelete();
            $table->string('action_type', 20)->default('print');
            $table->foreignId('logged_by')->constrained('users')->cascadeOnDelete();
            $table->dateTime('logged_at');
            $table->unsignedInteger('copies')->default(1);
            $table->string('ip_address', 45)->nullable();
            $table->text('remarks')->nullable();

            $table->index(['printable_document_id', 'action_type'], 'print_logs_doc_action_index');
        });

        Schema::create('digital_archive_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('printable_document_id')->nullable()->constrained('printable_documents')->nullOnDelete();
            $table->string('source_type', 120);
            $table->unsignedBigInteger('source_id');
            $table->string('request_number', 100)->nullable();
            $table->foreignId('equipment_id')->nullable()->constrained('equipment')->nullOnDelete();
            $table->foreignId('material_id')->nullable()->constrained('materials')->nullOnDelete();
            $table->date('record_date');
            $table->string('record_status', 100);
            $table->string('archive_status', 40)->default('filed');
            $table->char('archive_checksum', 64)->nullable();
            $table->string('template_version', 50)->default('v1');
            $table->json('search_metadata')->nullable();
            $table->foreignId('archived_by')->constrained('users')->cascadeOnDelete();
            $table->dateTime('archived_at');
            $table->date('retention_until')->nullable();
            $table->string('storage_reference', 1000)->nullable();
            $table->text('remarks')->nullable();

            $table->index(['source_type', 'source_id'], 'digital_archive_source_index');
            $table->index(['site_id', 'record_date'], 'digital_archive_site_date_index');
            $table->index('request_number');
            $table->index('equipment_id');
            $table->index('material_id');
            $table->index('record_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_archive_records');
        Schema::dropIfExists('print_logs');
        Schema::dropIfExists('printable_documents');
        Schema::dropIfExists('digital_signatures');
    }
};
