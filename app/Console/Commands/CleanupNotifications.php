<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupNotifications extends Command
{
    protected $signature = 'notifications:cleanup';
    protected $description = 'Delete notifications older than 90 days';

    public function handle()
    {
        $cutoff = now()->subDays(90);
        
        $deleted = DB::table('notifications')
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info("Deleted {$deleted} old notification(s).");
        
        return 0;
    }
}
