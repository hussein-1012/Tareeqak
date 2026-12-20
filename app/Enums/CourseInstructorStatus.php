<?php

declare(strict_types=1);

namespace App\Enums;

enum CourseInstructorStatus: string
{
    case Approved = 'approved';
    case Pending = 'pending';

    public function label(): string
    {
        return match ($this) {
            self::Approved => 'Approved',
            self::Pending => 'Pending',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Approved => 'emerald',
            self::Pending => 'amber',
        };
    }
}
