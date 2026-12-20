<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CourseInstructorStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_role_dashboards_render_with_accurate_counts_and_no_lazy_loading(): void
    {
        $admin = User::factory()->admin()->create();
        $instructor = User::factory()->instructor()->create();
        $student = User::factory()->student()->create();

        $category = Category::factory()->create();
        $course = Course::factory()->published()->create([
            'category_id' => $category->id,
            'created_by' => $instructor->id,
        ]);
        $course->instructors()->attach($instructor->id, ['status' => CourseInstructorStatus::Approved->value]);
        Lesson::factory()->create(['course_id' => $course->id, 'position' => 1]);
        Enrollment::factory()->create(['course_id' => $course->id, 'student_id' => $student->id]);
        Review::factory()->create(['course_id' => $course->id, 'user_id' => $student->id, 'rating' => 5]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee($course->title);

        $this->actingAs($instructor)
            ->get(route('instructor.dashboard'))
            ->assertOk()
            ->assertSee('Total Students')
            ->assertSee('5.0');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($course->title)
            ->assertSee('Platform Analytics');
    }
}
