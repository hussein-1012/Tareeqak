<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CourseInstructorStatus;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstructorPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_cannot_edit_or_view_students_of_another_instructors_course(): void
    {
        $owner = User::factory()->instructor()->create();
        $other = User::factory()->instructor()->create();

        $course = Course::factory()->published()->create(['created_by' => $owner->id]);
        $course->instructors()->attach($owner->id, ['status' => CourseInstructorStatus::Approved->value]);

        $this->actingAs($owner)->get(route('instructor.courses.edit', $course))->assertOk();
        $this->actingAs($owner)->get(route('instructor.courses.students', $course))->assertOk();

        $this->actingAs($other)->get(route('instructor.courses.edit', $course))->assertForbidden();
        $this->actingAs($other)->put(route('instructor.courses.update', $course), [
            'category_id' => $course->category_id,
            'title' => 'Hijacked',
            'summary' => 'Hijacked',
            'description' => 'Hijacked',
            'level' => $course->level->value,
        ])->assertForbidden();
        $this->actingAs($other)->get(route('instructor.courses.students', $course))->assertForbidden();
    }
}
