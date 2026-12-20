<?php

declare(strict_types=1);

use App\Http\Controllers\Instructor\AnnouncementController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\DashboardController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:instructor'])
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function (): void {
        Route::get('/pending', [DashboardController::class, 'pending'])->name('pending');

        Route::middleware('approved')->group(function (): void {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('courses', CourseController::class)->except(['show', 'destroy']);
            Route::patch('/courses/{course}/archive', [CourseController::class, 'archive'])->name('courses.archive');

            Route::get('/courses/{course}/lessons', [LessonController::class, 'index'])->name('lessons.index');
            Route::post('/courses/{course}/lessons', [LessonController::class, 'store'])->name('lessons.store');
            Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
            Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
            Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');
            Route::post('/courses/{course}/lessons/reorder', [LessonController::class, 'reorder'])->name('lessons.reorder');

            Route::get('/courses/{course}/students', StudentController::class)->name('courses.students');

            Route::post('/courses/{course}/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
            Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
        });
    });
