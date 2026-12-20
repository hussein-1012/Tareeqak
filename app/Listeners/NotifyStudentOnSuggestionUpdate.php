<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\SuggestionStatusUpdated;
use App\Notifications\SuggestionStatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyStudentOnSuggestionUpdate implements ShouldQueue
{
    public function handle(SuggestionStatusUpdated $event): void
    {
        $event->suggestion->user->notify(new SuggestionStatusNotification($event->suggestion));
    }
}
