<?php

namespace App\Listeners;

use App\Events\WelcomeToUserEvnet;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class WListener implements ShouldQueue
{
    use InteractsWithQueue;
    /**
     * Handle the event.
     */
    public function handle(WelcomeToUserEvnet $event): void
    {
        \Log::info("Welcome to our website");
        \Log::info($event->user);
    }
}
