<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CourseStatus;
use App\Enums\Role;
use App\Enums\SuggestionStatus;
use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSuggestion;
use App\Models\Enrollment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

class AdminDashboardStats
{
    public const CACHE_KEY = 'tareeqak.admin_stats';

    /** @return array<string, mixed> */
    public function get(): array
    {
        $ttl = (int) config('tareeqak.cache_ttl_seconds', 300);

        return Cache::remember(self::CACHE_KEY, $ttl, function (): array {
            $topCourses = Course::query()
                ->withCount('activeEnrollments')
                ->orderByDesc('active_enrollments_count')
                ->limit(5)
                ->get(['id', 'title']);

            $months = (int) config('tareeqak.chart_months', 6);
            $start = CarbonImmutable::now()->startOfMonth()->subMonths($months - 1);

            $rawMonthly = Enrollment::query()
                ->where('enrolled_at', '>=', $start)
                ->get(['enrolled_at'])
                ->groupBy(fn (Enrollment $e): string => $e->enrolled_at->format('Y-m'))
                ->map->count();

            $monthLabels = [];
            $monthValues = [];
            for ($i = 0; $i < $months; $i++) {
                $date = $start->addMonths($i);
                $monthLabels[] = $date->format('M Y');
                $monthValues[] = (int) ($rawMonthly[$date->format('Y-m')] ?? 0);
            }

            $categories = Category::query()
                ->withCount('courses')
                ->orderByDesc('courses_count')
                ->get(['id', 'name']);

            $latestEnrollments = Enrollment::query()
                ->with(['student:id,name,email,avatar_path', 'course:id,title'])
                ->latest('enrolled_at')
                ->limit(6)
                ->get();

            return [
                'total_students' => User::query()->role(Role::Student)->count(),
                'total_instructors' => User::query()->role(Role::Instructor)->status(UserStatus::Active)->count(),
                'published_courses' => Course::query()->where('status', CourseStatus::Published->value)->count(),
                'active_enrollments' => Enrollment::query()->activeOrCompleted()->count(),
                'pending_instructors' => User::query()->role(Role::Instructor)->status(UserStatus::Pending)->count(),
                'pending_suggestions' => CourseSuggestion::query()->where('status', SuggestionStatus::Pending->value)->count(),
                'top_courses_chart' => [
                    'labels' => $topCourses->pluck('title')->all(),
                    'values' => $topCourses->pluck('active_enrollments_count')->all(),
                ],
                'enrollments_chart' => [
                    'labels' => $monthLabels,
                    'values' => $monthValues,
                ],
                'categories_chart' => [
                    'labels' => $categories->pluck('name')->all(),
                    'values' => $categories->pluck('courses_count')->all(),
                ],
                'latest_enrollments' => $latestEnrollments,
            ];
        });
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
