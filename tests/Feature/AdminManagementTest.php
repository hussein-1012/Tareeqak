<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CourseInstructorStatus;
use App\Enums\CourseStatus;
use App\Enums\SuggestionStatus;
use App\Enums\UserStatus;
use App\Mail\InstructorApprovedMail;
use App\Models\Course;
use App\Models\CourseSuggestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_instructor_publish_course_and_convert_suggestion(): void
    {
        Mail::fake();
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $pendingInstructor = User::factory()->pendingInstructor()->create();
        $course1 = Course::factory()->published()->create();
        $course2 = Course::factory()->published()->create();

        $pendingInstructor->teachingCourses()->attach([
            $course1->id => ['status' => CourseInstructorStatus::Pending->value],
            $course2->id => ['status' => CourseInstructorStatus::Pending->value],
        ]);

        // Approve only course1
        $this->actingAs($admin)
            ->post(route('admin.users.approve', $pendingInstructor), [
                'course_ids' => [$course1->id],
            ])
            ->assertRedirect();

        $this->assertSame(UserStatus::Active, $pendingInstructor->fresh()->status);
        $this->assertDatabaseHas('course_instructor', [
            'course_id' => $course1->id,
            'user_id' => $pendingInstructor->id,
            'status' => CourseInstructorStatus::Approved->value,
        ]);
        $this->assertDatabaseMissing('course_instructor', [
            'course_id' => $course2->id,
            'user_id' => $pendingInstructor->id,
        ]);
        Mail::assertQueued(InstructorApprovedMail::class);

        // Publish pending course
        $pendingCourse = Course::factory()->pending()->create();
        $this->actingAs($admin)
            ->patch(route('admin.courses.publish', $pendingCourse))
            ->assertRedirect();
        $this->assertSame(CourseStatus::Published, $pendingCourse->fresh()->status);

        // Convert suggestion to draft course
        $suggestion = CourseSuggestion::factory()->create(['title' => 'Rust for Web']);
        $this->actingAs($admin)
            ->post(route('admin.suggestions.convert', $suggestion))
            ->assertRedirect();

        $this->assertSame(SuggestionStatus::Converted, $suggestion->fresh()->status);
        $this->assertDatabaseHas('courses', [
            'title' => 'Rust for Web',
            'status' => CourseStatus::Draft->value,
        ]);
    }
}
