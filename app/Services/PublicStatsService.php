<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CourseStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class PublicStatsService
{
    public const CACHE_KEY = 'tareeqak.public_stats';

    /** @return array{students: int, instructors: int, courses: int} */
    public function get(): array
    {
        $ttl = (int) config('tareeqak.cache_ttl_seconds', 300);

        return Cache::remember(self::CACHE_KEY, $ttl, function (): array {
            return [
                'students' => User::query()
                    ->role(Role::Student)
                    ->status(UserStatus::Active)
                    ->count(),
                'instructors' => User::query()
                    ->role(Role::Instructor)
                    ->status(UserStatus::Active)
                    ->count(),
                'courses' => Course::query()
                    ->where('status', CourseStatus::Published->value)
                    ->count(),
            ];
        });
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
