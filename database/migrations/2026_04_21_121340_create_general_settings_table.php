<?php

use App\Models\Media;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('website_name')->nullable();
            $table->foreignIdFor(Media::class, 'logo_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Media::class, 'favicon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('phone_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp_code')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->foreignIdFor(Media::class, 'footer_logo_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
