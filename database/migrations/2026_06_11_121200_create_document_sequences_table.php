<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('document_sequences')) {
            return;
        }

        Schema::create('document_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('scope')->default('');
            $table->string('period', 20);
            $table->string('prefix', 50);
            $table->unsignedBigInteger('number')->default(0);
            $table->timestamps();

            $table->unique(['type', 'scope', 'period']);
            $table->index(['type', 'period']);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('document_sequences')) {
            Schema::dropIfExists('document_sequences');
        }
    }
};
