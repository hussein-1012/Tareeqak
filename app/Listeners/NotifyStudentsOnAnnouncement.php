<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\EnrollmentStatus;
use App\Events\AnnouncementPosted;
use App\Models\User;
use App\Notifications\CourseAnnouncementNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class NotifyStudentsOnAnnouncement implements ShouldQueue
{
    public function handle(AnnouncementPosted $event): void
    {
        $studentIds = $event->announcement->course
            ->enrollments()
            ->where('status', EnrollmentStatus::Active->value)
            ->pluck('student_id');

        if ($studentIds->isEmpty()) {
            return;
        }

        $students = User::query()->whereIn('id', $studentIds)->get();
        Notification::send($students, new CourseAnnouncementNotification($event->announcement));
    }
}
