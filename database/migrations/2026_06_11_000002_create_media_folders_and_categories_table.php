<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 80)->unique();
            $table->string('description', 500)->nullable();
            $table->boolean('system')->default(false);
            $table->softDeletes();
            $table->timestamps();

            $table->index('name');
            $table->index('system');
        });

        Schema::create('media_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->string('name', 220);
            $table->string('slug', 220)->unique();
            $table->string('description', 500)->nullable();
            $table->boolean('system')->default(false);
            $table->softDeletes();
            $table->timestamps();

            $table->index('parent_id');
            $table->index('system');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_folders');
        Schema::dropIfExists('media_categories');
    }
};
