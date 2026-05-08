<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CompleteExpiredEvents extends Command
{
    protected $signature = 'events:complete-expired';
    protected $description = 'Mark events past end_date as completed';

    public function handle()
    {
        $now = now();
        
        $updated = DB::table('events')
            ->where('end_date', '<', $now)
            ->whereIn('status', ['active', 'upcoming'])
            ->update(['status' => 'completed']);

        $this->info("Marked {$updated} event(s) as completed.");
        
        return 0;
    }
}
