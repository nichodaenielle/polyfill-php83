<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireOldInvites extends Command
{
    protected $signature = 'invites:expire';
    protected $description = 'Delete invites older than 30 days';

    public function handle()
    {
        $cutoff = now()->subDays(30);
        
        $deleted = DB::table('invites')
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info("Deleted {$deleted} expired invite(s).");
        
        return 0;
    }
}
