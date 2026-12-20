<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CourseInstructorStatus;
use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\User;
use App\Notifications\StudentEnrolledNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_enrol_drop_and_reenrol_in_published_course(): void
    {
        Notification::fake();

        $instructor = User::factory()->instructor()->create();
        $student = User::factory()->student()->create();
        $course = Course::factory()->published()->create(['capacity' => 5]);
        $course->instructors()->attach($instructor->id, ['status' => CourseInstructorStatus::Approved->value]);

        $this->actingAs($student)
            ->post(route('student.enroll', $course))
            ->assertRedirect(route('student.learn', $course));

        $this->assertDatabaseHas('enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => EnrollmentStatus::Active->value,
        ]);

        Notification::assertSentTo($instructor, StudentEnrolledNotification::class);

        // Duplicate prevented
        $this->actingAs($student)
            ->post(route('student.enroll', $course))
            ->assertSessionHasErrors('course');

        // Drop
        $this->actingAs($student)
            ->delete(route('student.drop', $course))
            ->assertRedirect(route('student.courses.index'));

        $this->assertDatabaseHas('enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => EnrollmentStatus::Dropped->value,
        ]);

        // Re-enrol reactivates
        $this->actingAs($student)
            ->post(route('student.enroll', $course))
            ->assertRedirect(route('student.learn', $course));

        $this->assertDatabaseHas('enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => EnrollmentStatus::Active->value,
        ]);
    }

    public function test_student_cannot_enrol_in_full_or_unpublished_course(): void
    {
        $student1 = User::factory()->student()->create();
        $student2 = User::factory()->student()->create();

        $fullCourse = Course::factory()->published()->create(['capacity' => 1]);
        $this->actingAs($student1)->post(route('student.enroll', $fullCourse));

        $this->actingAs($student2)
            ->post(route('student.enroll', $fullCourse))
            ->assertSessionHasErrors('course');

        $draftCourse = Course::factory()->draft()->create();
        $this->actingAs($student2)
            ->post(route('student.enroll', $draftCourse))
            ->assertSessionHasErrors('course');
    }
}
