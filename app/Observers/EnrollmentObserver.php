<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Enrollment;
use App\Services\AdminDashboardStats;
use App\Services\InstructorDashboardStats;

class EnrollmentObserver
{
    public function saved(Enrollment $enrollment): void
    {
        AdminDashboardStats::forget();
        InstructorDashboardStats::forgetForCourses($enrollment->course->instructors()->pluck('users.id'));
    }

    public function deleted(Enrollment $enrollment): void
    {
        AdminDashboardStats::forget();
        InstructorDashboardStats::forgetForCourses($enrollment->course->instructors()->pluck('users.id'));
    }
}
