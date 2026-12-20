<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\CourseInstructorStatus;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\User;

class AnnouncementPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function create(User $user, Course $course): bool
    {
        return $user->isApprovedInstructor()
            && $course->instructors()
                ->where('users.id', $user->id)
                ->wherePivot('status', CourseInstructorStatus::Approved->value)
                ->exists();
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $announcement->instructor_id === $user->id;
    }
}
