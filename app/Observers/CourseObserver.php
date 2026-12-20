<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Course;
use App\Services\AdminDashboardStats;
use App\Services\InstructorDashboardStats;
use App\Services\PublicStatsService;

class CourseObserver
{
    public function saved(Course $course): void
    {
        PublicStatsService::forget();
        AdminDashboardStats::forget();
        InstructorDashboardStats::forgetForCourses($course->instructors()->pluck('users.id'));
    }

    public function deleted(Course $course): void
    {
        PublicStatsService::forget();
        AdminDashboardStats::forget();
        InstructorDashboardStats::forgetForCourses($course->instructors()->pluck('users.id'));
    }
}
