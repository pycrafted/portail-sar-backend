<?php

namespace App\Console\Commands;

use App\Models\SafetyMetric;
use Illuminate\Console\Command;

class IncrementDaysWithoutAccident extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'safety:increment-days';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Incrémente le compteur des jours sans accident (à exécuter chaque nuit à minuit)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $metric = SafetyMetric::getInstance();
        $metric->days_without_accident++;
        $metric->last_incremented_at = now();
        $metric->save();

        $this->info("Jours sans accident mis à jour : {$metric->days_without_accident}");

        return self::SUCCESS;
    }
}
