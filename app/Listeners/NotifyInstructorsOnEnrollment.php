<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\StudentEnrolled;
use App\Notifications\StudentEnrolledNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class NotifyInstructorsOnEnrollment implements ShouldQueue
{
    public function handle(StudentEnrolled $event): void
    {
        $instructors = $event->enrollment->course->approvedInstructors()->get();

        if ($instructors->isNotEmpty()) {
            Notification::send($instructors, new StudentEnrolledNotification($event->enrollment));
        }
    }
}
