<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Actions\DropEnrollment;
use App\Actions\EnrollStudent;
use App\Actions\MarkLessonComplete;
use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();

        $enrollments = $student->enrollments()
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->with(['course' => fn ($q) => $q->with('category:id,name')->withCount('lessons')])
            ->latest('enrolled_at')
            ->paginate((int) config('tareeqak.pagination.table'));

        $completedPerCourse = LessonProgress::query()
            ->join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('lesson_progress.user_id', $student->id)
            ->whereIn('lessons.course_id', $enrollments->pluck('course_id'))
            ->selectRaw('lessons.course_id, COUNT(*) as completed_count')
            ->groupBy('lessons.course_id')
            ->pluck('completed_count', 'lessons.course_id');

        $enrollments->getCollection()->each(function ($enrollment) use ($completedPerCourse): void {
            $total = $enrollment->course?->lessons_count ?? 0;
            $done = (int) ($completedPerCourse[$enrollment->course_id] ?? 0);
            $enrollment->progress_percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;
        });

        return view('student.courses.index', compact('enrollments'));
    }

    public function enroll(Request $request, Course $course, EnrollStudent $action): RedirectResponse
    {
        Gate::authorize('create', Enrollment::class);

        $action->execute($request->user(), $course);

        return redirect()->route('student.learn', $course)
            ->with('success', "You are now enrolled in {$course->title}!");
    }

    public function drop(Request $request, Course $course, DropEnrollment $action): RedirectResponse
    {
        $enrollment = $request->user()->enrollments()
            ->where('course_id', $course->id)
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->firstOrFail();

        Gate::authorize('drop', $enrollment);

        $action->execute($enrollment);

        return redirect()->route('student.courses.index')
            ->with('status', "You have dropped {$course->title}.");
    }

    public function learn(Request $request, Course $course): View
    {
        $student = $request->user();

        $enrollment = $student->enrollments()
            ->where('course_id', $course->id)
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
            ->firstOrFail();

        $course->load([
            'lessons',
            'announcements' => fn ($q) => $q->with('instructor:id,name')->limit(5),
        ]);

        $completedLessonIds = LessonProgress::query()
            ->where('user_id', $student->id)
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->pluck('lesson_id')
            ->all();

        $activeLessonId = $request->integer('lesson');
        $activeLesson = $course->lessons->firstWhere('id', $activeLessonId) ?? $course->lessons->first();

        $totalLessons = $course->lessons->count();
        $progressPercent = $totalLessons > 0
            ? (int) round((count($completedLessonIds) / $totalLessons) * 100)
            : 0;

        $myReview = $course->reviews()->where('user_id', $student->id)->first();

        return view('student.courses.learn', compact(
            'course',
            'enrollment',
            'activeLesson',
            'completedLessonIds',
            'progressPercent',
            'myReview'
        ));
    }

    public function completeLesson(Request $request, Lesson $lesson, MarkLessonComplete $action): RedirectResponse
    {
        Gate::authorize('view', $lesson);

        $action->execute($request->user(), $lesson);

        return back()->with('success', 'Lesson marked as complete!');
    }
}
