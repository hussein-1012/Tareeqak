<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Events\StudentEnrolled;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollStudent
{
    public function execute(User $student, Course $course): Enrollment
    {
        $enrollment = DB::transaction(function () use ($student, $course): Enrollment {
            /** @var Course $lockedCourse */
            $lockedCourse = Course::query()->whereKey($course->id)->lockForUpdate()->firstOrFail();

            if ($lockedCourse->status !== CourseStatus::Published) {
                throw ValidationException::withMessages([
                    'course' => 'You can only enrol in published courses.',
                ]);
            }

            $existing = Enrollment::query()
                ->where('course_id', $lockedCourse->id)
                ->where('student_id', $student->id)
                ->first();

            if ($existing && in_array($existing->status, [EnrollmentStatus::Active, EnrollmentStatus::Completed], true)) {
                throw ValidationException::withMessages([
                    'course' => 'You are already enrolled in this course.',
                ]);
            }

            if ($lockedCourse->capacity !== null) {
                $activeCount = Enrollment::query()
                    ->where('course_id', $lockedCourse->id)
                    ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value])
                    ->count();

                if ($activeCount >= $lockedCourse->capacity) {
                    throw ValidationException::withMessages([
                        'course' => 'This course has reached its maximum capacity.',
                    ]);
                }
            }

            if ($existing) {
                $existing->update([
                    'status' => EnrollmentStatus::Active,
                    'enrolled_at' => now(),
                    'completed_at' => null,
                ]);

                return $existing->fresh();
            }

            return Enrollment::query()->create([
                'course_id' => $lockedCourse->id,
                'student_id' => $student->id,
                'status' => EnrollmentStatus::Active,
                'enrolled_at' => now(),
            ]);
        });

        event(new StudentEnrolled($enrollment));

        return $enrollment;
    }
}
