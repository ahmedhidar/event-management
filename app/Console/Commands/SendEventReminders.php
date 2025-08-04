<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;
use Stringable;

class SendEventReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-event-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'send notification to all event attendees';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $this->info('SendEventReminders command is running at ' . now());
        $events=Event::with('attendees.user')->whereBetween('start_time',[now(),now()->addDay()])->get();
        $eventCount = $events->count();
        $eventLabel = \Illuminate\Support\Str::plural('event', $eventCount);
        $this->info("Sending reminder notification to all {$eventCount} {$eventLabel}");
        $events->each(function ($event) {
            $event->attendees->each(function ($attendee) use ($event) {
                $attendee->user->notify(new \App\Notifications\EventReminderNotification($event));
            });
        });
        $this->info('reminder notification sent successfully');
    }
}
