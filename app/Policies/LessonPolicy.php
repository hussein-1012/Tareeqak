<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\CourseInstructorStatus;
use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function view(User $user, Lesson $lesson): bool
    {
        if ($this->teachesCourse($user, $lesson->course)) {
            return true;
        }

        return $user->enrollments()
            ->where('course_id', $lesson->course_id)
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->exists();
    }

    public function create(User $user, Course $course): bool
    {
        return $this->teachesCourse($user, $course);
    }

    public function update(User $user, Lesson $lesson): bool
    {
        return $this->teachesCourse($user, $lesson->course);
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        return $this->teachesCourse($user, $lesson->course);
    }

    private function teachesCourse(User $user, Course $course): bool
    {
        return $user->isApprovedInstructor()
            && $course->instructors()
                ->where('users.id', $user->id)
                ->wherePivot('status', CourseInstructorStatus::Approved->value)
                ->exists();
    }
}
