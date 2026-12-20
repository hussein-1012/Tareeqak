<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class CourseAnnouncementNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Announcement $announcement) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $this->announcement->loadMissing('course:id,title,slug');

        return [
            'title' => "Announcement: {$this->announcement->title}",
            'message' => "{$this->announcement->course->title} — {$this->announcement->body}",
            'course_id' => $this->announcement->course_id,
        ];
    }
}
