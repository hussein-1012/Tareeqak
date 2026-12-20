<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\CourseSuggestion;
use App\Services\AdminDashboardStats;

class CourseSuggestionObserver
{
    public function saved(CourseSuggestion $suggestion): void
    {
        AdminDashboardStats::forget();
    }

    public function deleted(CourseSuggestion $suggestion): void
    {
        AdminDashboardStats::forget();
    }
}
