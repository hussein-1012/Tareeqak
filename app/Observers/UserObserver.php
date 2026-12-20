<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\User;
use App\Services\AdminDashboardStats;
use App\Services\PublicStatsService;

class UserObserver
{
    public function saved(User $user): void
    {
        PublicStatsService::forget();
        AdminDashboardStats::forget();
    }

    public function deleted(User $user): void
    {
        PublicStatsService::forget();
        AdminDashboardStats::forget();
    }
}
