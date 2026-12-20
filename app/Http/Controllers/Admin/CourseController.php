<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CourseInstructorStatus;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(private readonly FileStorageService $storage) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $courses = Course::query()
            ->with(['category:id,name', 'approvedInstructors:id,name'])
            ->withCount(['activeEnrollments', 'lessons'])
            ->when($search, fn ($q) => $q->search($search))
            ->when($status && CourseStatus::tryFrom($status), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate((int) config('tareeqak.pagination.table'))
            ->withQueryString();

        $statuses = CourseStatus::cases();

        return view('admin.courses.index', compact('courses', 'statuses', 'search', 'status'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->pluck('name', 'id')->all();
        $levels = CourseLevel::cases();
        $statuses = CourseStatus::cases();
        $instructors = User::query()->role(Role::Instructor)->status(UserStatus::Active)->orderBy('name')->get(['id', 'name']);

        return view('admin.courses.create', compact('categories', 'levels', 'statuses', 'instructors'));
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $instructorIds = $data['instructor_ids'] ?? [];
        unset($data['instructor_ids'], $data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->storage->storePublic($request->file('thumbnail'), 'thumbnails');
        }

        DB::transaction(function () use ($data, $instructorIds, $request): void {
            $course = Course::query()->create([
                ...$data,
                'created_by' => $request->user()->id,
                'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            ]);

            if (! empty($instructorIds)) {
                $syncData = collect($instructorIds)->mapWithKeys(fn ($id): array => [
                    (int) $id => ['status' => CourseInstructorStatus::Approved->value],
                ])->all();
                $course->instructors()->sync($syncData);
            }
        });

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function edit(Course $course): View
    {
        $course->load('approvedInstructors:id');
        $categories = Category::query()->orderBy('name')->pluck('name', 'id')->all();
        $levels = CourseLevel::cases();
        $statuses = CourseStatus::cases();
        $instructors = User::query()->role(Role::Instructor)->status(UserStatus::Active)->orderBy('name')->get(['id', 'name']);

        return view('admin.courses.edit', compact('course', 'categories', 'levels', 'statuses', 'instructors'));
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $instructorIds = $data['instructor_ids'] ?? [];
        unset($data['instructor_ids'], $data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $this->storage->storePublic(
                $request->file('thumbnail'),
                'thumbnails',
                $course->thumbnail_path
            );
        }

        DB::transaction(function () use ($course, $data, $instructorIds): void {
            $course->update($data);

            $syncData = collect($instructorIds)->mapWithKeys(fn ($id): array => [
                (int) $id => ['status' => CourseInstructorStatus::Approved->value],
            ])->all();
            $course->instructors()->sync($syncData);
        });

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('status', 'Course moved to trash.');
    }

    public function publish(Course $course): RedirectResponse
    {
        $course->update(['status' => CourseStatus::Published]);

        return back()->with('success', "{$course->title} is now published.");
    }

    public function archive(Course $course): RedirectResponse
    {
        $course->update(['status' => CourseStatus::Archived]);

        return back()->with('status', "{$course->title} has been archived.");
    }

    public function students(Course $course): View
    {
        $enrollments = $course->enrollments()
            ->with('student:id,name,email,avatar_path')
            ->latest('enrolled_at')
            ->paginate((int) config('tareeqak.pagination.table'));

        return view('admin.courses.students', compact('course', 'enrollments'));
    }
}
