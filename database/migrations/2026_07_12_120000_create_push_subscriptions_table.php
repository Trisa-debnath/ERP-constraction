<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->text('endpoint');
            $table->char('endpoint_hash', 64);   // sha256(endpoint) — endpoints are too long to index directly
            $table->string('public_key');        // browser p256dh key
            $table->string('auth_token');        // browser auth secret
            $table->string('content_encoding', 50)->nullable();
            $table->string('user_agent')->nullable();
            $table->dateTime('last_used_at')->nullable();
            $table->timestamps();

            // One row per unique browser endpoint.
            $table->unique('endpoint_hash');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
    }
};
