<?php

declare(strict_types=1);

namespace App\Providers;

use App\Mail\Transport\SendGridTransport;
use App\Models\Course;
use App\Models\CourseSuggestion;
use App\Models\Enrollment;
use App\Models\User;
use App\Observers\CourseObserver;
use App\Observers\CourseSuggestionObserver;
use App\Observers\EnrollmentObserver;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Mail::extend('sendgrid', function (): SendGridTransport {
            return new SendGridTransport((string) config('services.sendgrid.key'));
        });

        Model::preventLazyLoading(! app()->isProduction());

        Course::observe(CourseObserver::class);
        CourseSuggestion::observe(CourseSuggestionObserver::class);
        Enrollment::observe(EnrollmentObserver::class);
        User::observe(UserObserver::class);
    }
}
