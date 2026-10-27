<?php

use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Enums\NotificationType;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Site::class)->nullable()->constrained()->nullOnDelete();
            $table->string('type', 120);
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();
            $table->string('priority', 30)->default('normal');
            $table->string('dedupe_key', 190)->nullable();
            $table->dateTime('read_at')->nullable();
            $table->dateTime('created_at');

            $table->index(['user_id', 'read_at', 'created_at']);
            $table->index('site_id');
            $table->index('type');
            $table->index(['user_id', 'type', 'dedupe_key', 'created_at'], 'notifications_dedupe_lookup');
        });

        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained('notifications')->cascadeOnDelete();
            $table->enum('channel', NotificationChannel::values());
            $table->string('recipient')->nullable();
            $table->enum('status', NotificationDeliveryStatus::values())->default(NotificationDeliveryStatus::Queued->value);
            $table->string('provider_message_id')->nullable();
            $table->dateTime('attempted_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();

            $table->unique(['notification_id', 'channel']);
            $table->index('status');
        });

        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Site::class)->nullable()->constrained()->cascadeOnDelete();
            $table->enum('notification_type', NotificationType::values());
            $table->boolean('in_app_enabled')->default(true);
            $table->boolean('email_enabled')->default(true);
            $table->boolean('sms_enabled')->default(false);
            $table->boolean('whatsapp_enabled')->default(false);
            $table->boolean('push_enabled')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'site_id', 'notification_type'], 'notification_preferences_scope_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('notification_deliveries');
        Schema::dropIfExists('notifications');
    }
};
