<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MarkLessonComplete
{
    public function execute(User $student, Lesson $lesson): void
    {
        DB::transaction(function () use ($student, $lesson): void {
            LessonProgress::query()->firstOrCreate(
                [
                    'lesson_id' => $lesson->id,
                    'user_id' => $student->id,
                ],
                [
                    'completed_at' => now(),
                ]
            );

            $course = $lesson->course;
            $totalLessons = $course->lessons()->count();

            if ($totalLessons === 0) {
                return;
            }

            $completedLessons = LessonProgress::query()
                ->where('user_id', $student->id)
                ->whereIn('lesson_id', $course->lessons()->select('id'))
                ->count();

            if ($completedLessons >= $totalLessons) {
                Enrollment::query()
                    ->where('course_id', $course->id)
                    ->where('student_id', $student->id)
                    ->where('status', EnrollmentStatus::Active->value)
                    ->update([
                        'status' => EnrollmentStatus::Completed->value,
                        'completed_at' => now(),
                    ]);
            }
        });
    }
}
