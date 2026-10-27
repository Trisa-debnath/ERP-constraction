<?php

use App\Console\Commands\CheckStockAlertsCommand;
use App\Console\Commands\ReleaseSubcontractorRetentionCommand;
use App\Console\Commands\SendEquipmentMaintenanceRemindersCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(SendEquipmentMaintenanceRemindersCommand::class)
    // ->hourly()
    ->twiceDaily(9, 18)
    ->withoutOverlapping();
Schedule::command(CheckStockAlertsCommand::class)
    ->twiceDaily(9, 18)
    ->withoutOverlapping();
Schedule::command(ReleaseSubcontractorRetentionCommand::class)
    ->dailyAt('01:00')
    ->withoutOverlapping();
