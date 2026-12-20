<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $categorySlug = $request->string('category')->toString();
        $level = $request->string('level')->toString();
        $sort = $request->string('sort', 'newest')->toString();

        $query = Course::query()
            ->published()
            ->with(['category:id,name,slug', 'approvedInstructors:id,name,avatar_path'])
            ->withCount('activeEnrollments')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->search($search)
            ->filterCategory($categorySlug)
            ->filterLevel($level);

        match ($sort) {
            'popular' => $query->popular(),
            'rated' => $query->topRated(),
            default => $query->latest(),
        };

        $courses = $query->paginate((int) config('tareeqak.pagination.catalog'))->withQueryString();
        $categories = Category::query()->orderBy('name')->get(['id', 'name', 'slug']);
        $levels = CourseLevel::cases();

        return view('public.courses.index', compact('courses', 'categories', 'levels', 'search', 'categorySlug', 'level', 'sort'));
    }

    public function show(Request $request, Course $course): View
    {
        if ($course->status !== CourseStatus::Published) {
            abort(404);
        }

        $course->load([
            'category:id,name,slug',
            'approvedInstructors:id,name,headline,bio,avatar_path',
            'lessons:id,course_id,title,position',
            'reviews' => fn ($q) => $q->with('user:id,name,avatar_path')->latest(),
        ])->loadCount(['activeEnrollments', 'reviews'])
            ->loadAvg('reviews', 'rating');

        $enrollment = null;
        if ($request->user()) {
            $enrollment = $request->user()->enrollments()
                ->where('course_id', $course->id)
                ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
                ->first();
        }

        return view('public.courses.show', compact('course', 'enrollment'));
    }
}
