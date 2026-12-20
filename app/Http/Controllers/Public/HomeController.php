<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Services\PublicStatsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicStatsService $statsService): View
    {
        $stats = $statsService->get();

        $featuredCourses = Course::query()
            ->published()
            ->with(['category:id,name,slug', 'approvedInstructors:id,name,avatar_path'])
            ->withCount('activeEnrollments')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('active_enrollments_count')
            ->limit(6)
            ->get();

        $categories = Category::query()
            ->withCount(['courses' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('public.home', compact('stats', 'featuredCourses', 'categories'));
    }
}
