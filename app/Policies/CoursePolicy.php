<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\CourseInstructorStatus;
use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isApprovedInstructor();
    }

    public function view(User $user, Course $course): bool
    {
        return $this->isApprovedInstructorFor($user, $course);
    }

    public function create(User $user): bool
    {
        return $user->isApprovedInstructor();
    }

    public function update(User $user, Course $course): bool
    {
        return $this->isApprovedInstructorFor($user, $course);
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->isApprovedInstructorFor($user, $course) && $course->created_by === $user->id;
    }

    public function publish(User $user, Course $course): bool
    {
        return false;
    }

    private function isApprovedInstructorFor(User $user, Course $course): bool
    {
        if (! $user->isApprovedInstructor()) {
            return false;
        }

        return $course->instructors()
            ->where('users.id', $user->id)
            ->wherePivot('status', CourseInstructorStatus::Approved->value)
            ->exists();
    }
}
