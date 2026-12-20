<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\AdminDashboardStats;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AdminDashboardStats $statsService): View
    {
        $stats = $statsService->get();

        $courses = Course::query()
            ->withCount(['activeEnrollments', 'approvedInstructors'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->paginate((int) config('tareeqak.pagination.table'));

        return view('admin.dashboard', compact('stats', 'courses'));
    }
}
