<?php

declare(strict_types=1);

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __invoke(Request $request, Course $course): View
    {
        Gate::authorize('view', $course);

        $search = $request->string('search')->toString();
        $totalLessons = $course->lessons()->count();

        $enrollments = $course->enrollments()
            ->with('student:id,name,email,avatar_path')
            ->when($search, function ($query) use ($search): void {
                $query->whereHas('student', function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('enrolled_at')
            ->paginate((int) config('tareeqak.pagination.table'))
            ->withQueryString();

        $studentIds = $enrollments->pluck('student_id');
        $completedCounts = LessonProgress::query()
            ->join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('lessons.course_id', $course->id)
            ->whereIn('lesson_progress.user_id', $studentIds)
            ->selectRaw('lesson_progress.user_id, COUNT(*) as completed_count')
            ->groupBy('lesson_progress.user_id')
            ->pluck('completed_count', 'lesson_progress.user_id');

        $enrollments->getCollection()->each(function ($enrollment) use ($completedCounts, $totalLessons): void {
            $done = (int) ($completedCounts[$enrollment->student_id] ?? 0);
            $enrollment->progress_percent = $totalLessons > 0 ? (int) round(($done / $totalLessons) * 100) : 0;
        });

        return view('instructor.courses.students', compact('course', 'enrollments', 'search'));
    }
}
