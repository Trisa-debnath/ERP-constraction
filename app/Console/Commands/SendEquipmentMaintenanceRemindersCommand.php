<?php

namespace App\Console\Commands;

use App\Modules\Equipment\Services\EquipmentMaintenanceReminderService;
use Illuminate\Console\Command;

class SendEquipmentMaintenanceRemindersCommand extends Command
{
    protected $signature = 'equipment:maintenance-reminders';

    protected $description = 'Generate upcoming and overdue equipment maintenance reminders.';

    public function handle(EquipmentMaintenanceReminderService $reminderService): int
    {
        $result = $reminderService->processUpcomingAndOverdue();

        $this->info(sprintf(
            'Processed %d plans, synced %d reminders, triggered %d reminders.',
            $result['plans_processed'],
            $result['reminders_created_or_updated'],
            $result['reminders_triggered'],
        ));

        return self::SUCCESS;
    }
}
