<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\CourseSuggestion;
use App\Models\SuggestionVote;
use App\Models\User;

class ToggleSuggestionVote
{
    public function execute(User $user, CourseSuggestion $suggestion): bool
    {
        $existing = SuggestionVote::query()
            ->where('course_suggestion_id', $suggestion->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        SuggestionVote::query()->create([
            'course_suggestion_id' => $suggestion->id,
            'user_id' => $user->id,
        ]);

        return true;
    }
}
