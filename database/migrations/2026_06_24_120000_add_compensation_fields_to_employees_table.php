<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('hourly_rate', 12, 2)->default(0)->after('department_id');
            $table->decimal('daily_rate', 12, 2)->default(0)->after('hourly_rate');
            $table->decimal('monthly_salary', 12, 2)->default(0)->after('daily_rate');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['hourly_rate', 'daily_rate', 'monthly_salary']);
        });
    }
};
