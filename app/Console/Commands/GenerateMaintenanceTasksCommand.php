<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MaintenanceSchedule;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateMaintenanceTasksCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maintenance:generate-tasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate work orders for due maintenance schedules';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting maintenance task generation...');
        Log::info('GenerateMaintenanceTasksCommand started.');

        $today = Carbon::today();

        $dueSchedules = MaintenanceSchedule::where('next_due_date', '<=', $today)->get();

        if ($dueSchedules->isEmpty()) {
            $this->info('No maintenance schedules due today.');
            return 0;
        }

        foreach ($dueSchedules as $schedule) {
            // Generate a work order
            WorkOrder::create([
                'title' => '[Maintenance] ' . $schedule->title,
                'maintenance_schedule_id' => $schedule->id,
                'ticket_id' => null, // No ticket associated
                'assigned_to' => $schedule->assigned_to,
                'status' => 'pending',
                'notes' => $schedule->description,
            ]);

            // Calculate next due date
            $nextDueDate = Carbon::parse($schedule->next_due_date);
            switch ($schedule->frequency) {
                case 'daily':
                    $nextDueDate->addDay();
                    break;
                case 'weekly':
                    $nextDueDate->addWeek();
                    break;
                case 'monthly':
                    $nextDueDate->addMonth();
                    break;
                case 'yearly':
                    $nextDueDate->addYear();
                    break;
            }

            // In case the schedule was very overdue, fast forward until the next instance is in the future
            while ($nextDueDate->lessThanOrEqualTo($today)) {
                switch ($schedule->frequency) {
                    case 'daily': $nextDueDate->addDay(); break;
                    case 'weekly': $nextDueDate->addWeek(); break;
                    case 'monthly': $nextDueDate->addMonth(); break;
                    case 'yearly': $nextDueDate->addYear(); break;
                }
            }

            $schedule->update([
                'next_due_date' => $nextDueDate->format('Y-m-d')
            ]);

            $this->info("Generated work order for schedule ID: {$schedule->id}");
        }

        $this->info('Maintenance task generation completed successfully.');
        Log::info('GenerateMaintenanceTasksCommand completed.');

        return 0;
    }
}
