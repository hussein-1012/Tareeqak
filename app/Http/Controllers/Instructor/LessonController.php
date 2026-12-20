<?php

declare(strict_types=1);

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\LessonRequest;
use App\Http\Requests\Instructor\ReorderLessonsRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function __construct(private readonly FileStorageService $storage) {}

    public function index(Course $course): View
    {
        Gate::authorize('update', $course);

        $course->load(['lessons', 'announcements' => fn ($q) => $q->with('instructor:id,name')->latest()]);

        return view('instructor.lessons.index', compact('course'));
    }

    public function store(LessonRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('create', [Lesson::class, $course]);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            $data['file_path'] = $this->storage->storePublic($request->file('file'), 'lessons');
        }
        unset($data['file']);

        $nextPosition = ((int) $course->lessons()->max('position')) + 1;

        $course->lessons()->create([
            ...$data,
            'position' => $data['position'] ?? $nextPosition,
        ]);

        return redirect()->route('instructor.lessons.index', $course)
            ->with('success', 'Lesson added successfully.');
    }

    public function edit(Lesson $lesson): View
    {
        Gate::authorize('update', $lesson);

        $lesson->load('course:id,title');

        return view('instructor.lessons.edit', compact('lesson'));
    }

    public function update(LessonRequest $request, Lesson $lesson): RedirectResponse
    {
        Gate::authorize('update', $lesson);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            $data['file_path'] = $this->storage->storePublic(
                $request->file('file'),
                'lessons',
                $lesson->file_path
            );
        }
        unset($data['file']);

        $lesson->update($data);

        return redirect()->route('instructor.lessons.index', $lesson->course_id)
            ->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        Gate::authorize('delete', $lesson);

        $courseId = $lesson->course_id;
        $this->storage->deletePublic($lesson->file_path);
        $lesson->delete();

        return redirect()->route('instructor.lessons.index', $courseId)
            ->with('status', 'Lesson deleted.');
    }

    public function reorder(ReorderLessonsRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated = $request->validated();

        DB::transaction(function () use ($course, $validated): void {
            foreach ($validated['positions'] as $lessonId => $position) {
                $course->lessons()
                    ->whereKey((int) $lessonId)
                    ->update(['position' => (int) $position]);
            }
        });

        return back()->with('success', 'Lesson order updated.');
    }
}
