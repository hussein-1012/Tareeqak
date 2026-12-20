<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = $request->user();

        $enrollments = $student->enrollments()
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->with([
                'course' => fn ($q) => $q->with('category:id,name')->withCount('lessons'),
            ])
            ->latest('enrolled_at')
            ->get();

        $completedLessonIds = LessonProgress::query()
            ->where('user_id', $student->id)
            ->pluck('lesson_id');

        $courseIds = $enrollments->pluck('course_id');

        // Single query to count completed lessons per course
        $completedPerCourse = LessonProgress::query()
            ->join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('lesson_progress.user_id', $student->id)
            ->whereIn('lessons.course_id', $courseIds)
            ->selectRaw('lessons.course_id, COUNT(*) as completed_count')
            ->groupBy('lessons.course_id')
            ->pluck('completed_count', 'lessons.course_id');

        $enrollments->each(function ($enrollment) use ($completedPerCourse): void {
            $total = $enrollment->course?->lessons_count ?? 0;
            $done = (int) ($completedPerCourse[$enrollment->course_id] ?? 0);
            $enrollment->progress_percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;
        });

        $completedCount = $enrollments->where('status', EnrollmentStatus::Completed)->count();

        $recentAnnouncements = Announcement::query()
            ->whereIn('course_id', $courseIds)
            ->with(['course:id,title,slug', 'instructor:id,name'])
            ->latest()
            ->limit(5)
            ->get();

        $mySuggestions = $student->suggestions()
            ->withCount('votes')
            ->latest()
            ->limit(5)
            ->get();

        return view('student.dashboard', compact(
            'enrollments',
            'completedCount',
            'recentAnnouncements',
            'mySuggestions',
            'completedLessonIds'
        ));
    }
}
