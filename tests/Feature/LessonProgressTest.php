<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LessonProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_completing_all_lessons_marks_enrollment_completed(): void
    {
        $student = User::factory()->student()->create();
        $course = Course::factory()->published()->create();
        $lesson1 = Lesson::factory()->create(['course_id' => $course->id, 'position' => 1]);
        $lesson2 = Lesson::factory()->create(['course_id' => $course->id, 'position' => 2]);

        $enrollment = Enrollment::factory()->create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => EnrollmentStatus::Active,
        ]);

        $this->actingAs($student)->post(route('student.lessons.complete', $lesson1))->assertRedirect();
        $this->assertSame(EnrollmentStatus::Active, $enrollment->fresh()->status);

        $this->actingAs($student)->post(route('student.lessons.complete', $lesson2))->assertRedirect();
        $enrollment->refresh();
        $this->assertSame(EnrollmentStatus::Completed, $enrollment->status);
        $this->assertNotNull($enrollment->completed_at);
    }
}
