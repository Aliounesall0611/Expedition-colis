<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanOldNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:clean-old {--days=30 : Nombre de jours à conserver}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supprime les notifications plus anciennes que X jours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);

        $count = Notification::where('created_at', '<', $date)
            ->where('is_read', true) // Seulement les notifications lues
            ->delete();

        $this->info("✅ {$count} notifications supprimées (plus de {$days} jours)");

        return Command::SUCCESS;
    }
}