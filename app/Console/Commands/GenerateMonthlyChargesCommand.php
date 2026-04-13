<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Unit;
use App\Models\MaintenanceCharge;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyChargesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'finance:generate-monthly-charges';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly maintenance charges for all units';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting monthly maintenance charge generation...');
        Log::info('GenerateMonthlyChargesCommand started.');

        $now = Carbon::now();
        $month = $now->month;
        $year = $now->year;

        $units = Unit::all();

        if ($units->isEmpty()) {
            $this->info('No units found.');
            return 0;
        }

        $count = 0;

        foreach ($units as $unit) {
            // Check if charge already exists for this unit this month/year
            $exists = MaintenanceCharge::where('unit_id', $unit->id)
                ->where('month', $month)
                ->where('year', $year)
                ->exists();

            if (!$exists) {
                // Determine base charge. Assuming 10 * square_feet or a flat rate of 1000 if not available.
                $baseFee = $unit->square_feet ? ($unit->square_feet * 10) : 1000;

                MaintenanceCharge::create([
                    'unit_id' => $unit->id,
                    'month' => $month,
                    'year' => $year,
                    'amount' => $baseFee,
                    'status' => 'pending',
                ]);

                $count++;
            }
        }

        $this->info("Generated $count new maintenance charges.");
        Log::info("GenerateMonthlyChargesCommand completed: $count charges generated.");

        return 0;
    }
}
