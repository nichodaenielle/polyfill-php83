<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;
use App\Models\User;

class SendAttendanceReminders extends Command
{
    protected $signature = 'attendance:send-reminders';
    protected $description = 'Email instructors about upcoming events';

    public function handle()
    {
        $tomorrow = now()->addDay()->startOfDay();
        $endOfTomorrow = now()->addDay()->endOfDay();
        
        $events = Event::whereBetween('start_date', [$tomorrow, $endOfTomorrow])
            ->where('status', 'upcoming')
            ->with('tenant')
            ->get();

        $sent = 0;
        
        foreach ($events as $event) {
            $instructors = User::where('tenant_id', $event->tenant_id)
                ->whereJsonContains('roles', 'instructor')
                ->get();

            foreach ($instructors as $instructor) {
                try {
                    Mail::raw(
                        "Reminder: Event '{$event->name}' is scheduled for tomorrow at " . 
                        $event->start_date->format('h:i A') . ".\n\n" .
                        "Please ensure attendance is marked.",
                        function ($message) use ($instructor, $event) {
                            $message->to($instructor->email)
                                ->subject("Event Reminder: {$event->name}");
                        }
                    );
                    $sent++;
                } catch (\Exception $e) {
                    $this->error("Failed to send reminder to {$instructor->email}: {$e->getMessage()}");
                }
            }
        }

        $this->info("Sent {$sent} reminder(s) for " . count($events) . " event(s).");
        
        return 0;
    }
}
