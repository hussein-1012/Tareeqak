<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class StudentEnrolledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Enrollment $enrollment) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        $this->enrollment->loadMissing(['student:id,name', 'course:id,title,slug']);

        return [
            'title' => 'New Student Enrolled',
            'message' => "{$this->enrollment->student->name} enrolled in {$this->enrollment->course->title}.",
            'course_id' => $this->enrollment->course_id,
        ];
    }
}
