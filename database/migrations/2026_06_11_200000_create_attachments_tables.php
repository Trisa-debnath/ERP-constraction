<?php

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('attachable_type', 120);
            $table->unsignedBigInteger('attachable_id');
            $table->string('purpose', 120)->nullable();
            $table->string('original_name', 255);
            $table->string('stored_name', 255);
            $table->string('storage_disk', 80)->default(config('filesystems.default', 'private'));
            $table->string('storage_path', 1000);
            $table->string('mime_type', 150);
            $table->string('file_extension', 20);
            $table->unsignedBigInteger('file_size');
            $table->char('checksum_sha256', 64)->nullable();
            $table->string('caption', 500)->nullable();
            $table->json('metadata')->nullable();
            $table->foreignIdFor(User::class, 'uploaded_by')->constrained('users');
            $table->dateTime('uploaded_at');
            $table->foreignId('media_folder_id')
                ->nullable()
                ->constrained('media_folders')
                ->nullOnDelete();
            $table->foreignId('media_category_id')
                ->nullable()
                ->constrained('media_categories')
                ->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['attachable_type', 'attachable_id'], 'attachments_attachable_index');
            $table->index('site_id');
            $table->index('purpose');
            $table->index('checksum_sha256');
            $table->index('media_folder_id');
            $table->index('media_category_id');
        });

        Schema::create('file_download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained('users');
            $table->unsignedBigInteger('document_version_id')->nullable();
            $table->foreignIdFor(Attachment::class)->nullable()->constrained('attachments')->nullOnDelete();
            $table->dateTime('downloaded_at');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->index('user_id');
            $table->index('downloaded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('file_download_logs');
        Schema::dropIfExists('attachments');
    }
};
