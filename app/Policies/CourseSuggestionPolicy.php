<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CourseSuggestion;
use App\Models\User;

class CourseSuggestionPolicy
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

    public function vote(User $user, CourseSuggestion $suggestion): bool
    {
        return $user->isStudent();
    }

    public function moderate(User $user, CourseSuggestion $suggestion): bool
    {
        return false;
    }
}
