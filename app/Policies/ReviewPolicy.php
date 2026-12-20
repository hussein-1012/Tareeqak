<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function upsert(User $user, Course $course): bool
    {
        if (! $user->isStudent()) {
            return false;
        }

        return $user->enrollments()
            ->where('course_id', $course->id)
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->exists();
    }

    public function delete(User $user, Review $review): bool
    {
        return $user->isAdmin() || $review->user_id === $user->id;
    }
}
