<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\CourseSuggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SuggestionStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly CourseSuggestion $suggestion) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Course Suggestion Updated',
            'message' => "Your suggestion \"{$this->suggestion->title}\" is now {$this->suggestion->status->label()}.",
            'suggestion_id' => $this->suggestion->id,
        ];
    }
}
