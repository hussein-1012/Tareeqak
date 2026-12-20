<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;

class DropEnrollment
{
    public function execute(Enrollment $enrollment): Enrollment
    {
        $enrollment->update([
            'status' => EnrollmentStatus::Dropped,
        ]);

        return $enrollment;
    }
}
