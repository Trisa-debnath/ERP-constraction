<?php

use App\Models\User;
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
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('method', 10)->default('GET');
            $table->text('url')->nullable();
            $table->string('route_name')->nullable();
            $table->string('user_type')->nullable();   // admin|customer|driver
            $table->string('ip');
            $table->string('user_agent')->nullable();
            $table->string('session_id')->nullable();
            $table->json('request_payload')->nullable();   // sanitised (no passwords)
            $table->smallInteger('response_status')->nullable();
            $table->string('referer', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};
