<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function create(User $user): bool
    {
        return $user->isStudent();
    }

    public function drop(User $user, Enrollment $enrollment): bool
    {
        return $user->isStudent() && $enrollment->student_id === $user->id;
    }
}
