<?php

declare(strict_types=1);

use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ReviewController;
use App\Http\Controllers\Student\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/my-courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/learn/{course:slug}', [CourseController::class, 'learn'])->name('learn');

        Route::post('/courses/{course:slug}/enroll', [CourseController::class, 'enroll'])->name('enroll');
        Route::delete('/courses/{course:slug}/drop', [CourseController::class, 'drop'])->name('drop');
        Route::post('/lessons/{lesson}/complete', [CourseController::class, 'completeLesson'])->name('lessons.complete');
        Route::post('/courses/{course:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

        Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
        Route::get('/suggestions/create', [SuggestionController::class, 'create'])->name('suggestions.create');
        Route::post('/suggestions', [SuggestionController::class, 'store'])->name('suggestions.store');
        Route::post('/suggestions/{suggestion}/vote', [SuggestionController::class, 'vote'])->name('suggestions.vote');
    });
