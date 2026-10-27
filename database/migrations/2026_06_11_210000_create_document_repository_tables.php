<?php

use App\Enums\AttachmentVisibility;
use App\Enums\RecordStatus;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 80)->unique();
            $table->string('description', 500)->nullable();
            $table->string('status', 40)->default(RecordStatus::Active->value);
            $table->timestamps();

            $table->index('status');
            $table->index('name');
        });

        Schema::create('document_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('document_folders')->nullOnDelete();
            $table->string('name', 220);
            $table->string('path', 1000)->nullable();
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->softDeletes();
            $table->timestamps();

            $table->index('site_id');
            $table->index('parent_id');
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('folder_id')->nullable()->constrained('document_folders')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('document_categories')->nullOnDelete();
            $table->string('document_number', 100)->nullable()->unique();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->unsignedInteger('current_version_no')->default(1);
            $table->string('visibility', 40)->default(AttachmentVisibility::SiteUsers->value);
            $table->boolean('is_locked')->default(false);
            $table->dateTime('archived_at')->nullable();
            $table->foreignIdFor(User::class, 'created_by')->constrained('users');
            $table->foreignIdFor(User::class, 'updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index('site_id');
            $table->index('category_id');
            $table->index('folder_id');
            $table->index('title');
            $table->index('archived_at');
        });

        Schema::create('document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->unsignedInteger('version_no');
            $table->string('original_name', 255);
            $table->string('stored_name', 255);
            $table->string('storage_disk', 80)->default(config('construction.storage.private_disk', 'private'));
            $table->string('storage_path', 1000);
            $table->string('mime_type', 150);
            $table->string('file_extension', 20);
            $table->unsignedBigInteger('file_size');
            $table->char('checksum_sha256', 64)->nullable();
            $table->text('change_notes')->nullable();
            $table->foreignIdFor(User::class, 'uploaded_by')->constrained('users');
            $table->dateTime('uploaded_at');
            $table->timestamps();

            $table->unique(['document_id', 'version_no']);
            $table->index('checksum_sha256');
            $table->index('uploaded_by');
            $table->index('uploaded_at');
        });

        Schema::table('file_download_logs', function (Blueprint $table) {
            $table->foreign('document_version_id')
                ->references('id')
                ->on('document_versions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('file_download_logs', function (Blueprint $table) {
            $table->dropForeign(['document_version_id']);
        });

        Schema::dropIfExists('document_versions');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_folders');
        Schema::dropIfExists('document_categories');
    }
};
