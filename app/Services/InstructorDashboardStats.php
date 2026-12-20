<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Review;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class InstructorDashboardStats
{
    /** @return array<string, mixed> */
    public function get(User $instructor): array
    {
        $ttl = (int) config('tareeqak.cache_ttl_seconds', 300);

        return Cache::remember(self::cacheKey($instructor->id), $ttl, function () use ($instructor): array {
            $courses = $instructor->approvedTeachingCourses()
                ->withCount(['activeEnrollments'])
                ->get(['courses.id', 'courses.title']);

            $courseIds = $courses->pluck('id');

            $totalStudents = Enrollment::query()
                ->whereIn('course_id', $courseIds)
                ->activeOrCompleted()
                ->distinct('student_id')
                ->count('student_id');

            $averageRating = Review::query()
                ->whereIn('course_id', $courseIds)
                ->avg('rating');

            $months = (int) config('tareeqak.chart_months', 6);
            $start = CarbonImmutable::now()->startOfMonth()->subMonths($months - 1);

            $rawMonthly = Enrollment::query()
                ->whereIn('course_id', $courseIds)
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

            $latestEnrollments = Enrollment::query()
                ->whereIn('course_id', $courseIds)
                ->with(['student:id,name,email,avatar_path', 'course:id,title'])
                ->latest('enrolled_at')
                ->limit(5)
                ->get();

            $latestReviews = Review::query()
                ->whereIn('course_id', $courseIds)
                ->with(['user:id,name,avatar_path', 'course:id,title'])
                ->latest()
                ->limit(5)
                ->get();

            return [
                'courses_count' => $courses->count(),
                'total_students' => $totalStudents,
                'average_rating' => $averageRating ? round((float) $averageRating, 1) : 0.0,
                'enrollments_chart' => ['labels' => $monthLabels, 'values' => $monthValues],
                'students_per_course_chart' => [
                    'labels' => $courses->pluck('title')->all(),
                    'values' => $courses->pluck('active_enrollments_count')->all(),
                ],
                'latest_enrollments' => $latestEnrollments,
                'latest_reviews' => $latestReviews,
            ];
        });
    }

    public static function cacheKey(int $instructorId): string
    {
        return "tareeqak.instructor_stats.{$instructorId}";
    }

    public static function forgetForCourses(Collection|array $instructorIds): void
    {
        foreach ($instructorIds as $id) {
            Cache::forget(self::cacheKey((int) $id));
        }
    }
}
