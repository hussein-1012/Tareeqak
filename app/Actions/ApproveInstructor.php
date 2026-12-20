<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\CourseInstructorStatus;
use App\Enums\UserStatus;
use App\Mail\InstructorApprovedMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ApproveInstructor
{
    /** @param array<int, int> $approvedCourseIds */
    public function execute(User $instructor, array $approvedCourseIds = []): void
    {
        DB::transaction(function () use ($instructor, $approvedCourseIds): void {
            $instructor->update([
                'status' => UserStatus::Active,
            ]);

            $pendingIds = $instructor->teachingCourses()
                ->wherePivot('status', CourseInstructorStatus::Pending->value)
                ->pluck('courses.id')
                ->all();

            foreach ($pendingIds as $courseId) {
                if (in_array((int) $courseId, $approvedCourseIds, true)) {
                    $instructor->teachingCourses()->updateExistingPivot($courseId, [
                        'status' => CourseInstructorStatus::Approved->value,
                    ]);
                } else {
                    $instructor->teachingCourses()->detach($courseId);
                }
            }
        });

        Mail::to($instructor->email)->queue(new InstructorApprovedMail($instructor));
    }
}
