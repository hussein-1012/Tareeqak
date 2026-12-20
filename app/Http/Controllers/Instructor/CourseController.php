<?php

declare(strict_types=1);

namespace App\Http\Controllers\Instructor;

use App\Enums\CourseInstructorStatus;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(private readonly FileStorageService $storage) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Course::class);

        $courses = $request->user()
            ->approvedTeachingCourses()
            ->with('category:id,name')
            ->withCount(['activeEnrollments', 'lessons'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->paginate((int) config('tareeqak.pagination.table'));

        return view('instructor.courses.index', compact('courses'));
    }

    public function create(): View
    {
        Gate::authorize('create', Course::class);

        $categories = Category::query()->orderBy('name')->pluck('name', 'id')->all();
        $levels = CourseLevel::cases();

        return view('instructor.courses.create', compact('categories', 'levels'));
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        Gate::authorize('create', Course::class);

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->storage->storePublic($request->file('thumbnail'), 'thumbnails');
        }
        unset($data['thumbnail']);

        $instructor = $request->user();

        DB::transaction(function () use ($data, $instructor): void {
            $course = Course::query()->create([
                ...$data,
                'created_by' => $instructor->id,
                'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
                'status' => CourseStatus::Pending,
            ]);

            $course->instructors()->attach($instructor->id, [
                'status' => CourseInstructorStatus::Approved->value,
            ]);
        });

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course submitted and awaiting admin approval.');
    }

    public function edit(Course $course): View
    {
        Gate::authorize('update', $course);

        $categories = Category::query()->orderBy('name')->pluck('name', 'id')->all();
        $levels = CourseLevel::cases();

        return view('instructor.courses.edit', compact('course', 'categories', 'levels'));
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->storage->storePublic(
                $request->file('thumbnail'),
                'thumbnails',
                $course->thumbnail_path
            );
        }
        unset($data['thumbnail']);

        $course->update($data);

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function archive(Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $course->update(['status' => CourseStatus::Archived]);

        return redirect()->route('instructor.courses.index')
            ->with('status', 'Course archived.');
    }
}
