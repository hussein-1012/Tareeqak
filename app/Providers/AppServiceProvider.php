<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Course;
use App\Models\CourseSuggestion;
use App\Models\Enrollment;
use App\Models\User;
use App\Observers\CourseObserver;
use App\Observers\CourseSuggestionObserver;
use App\Observers\EnrollmentObserver;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Course::observe(CourseObserver::class);
        CourseSuggestion::observe(CourseSuggestionObserver::class);
        Enrollment::observe(EnrollmentObserver::class);
        User::observe(UserObserver::class);
    }
}
