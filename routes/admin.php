<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SuggestionController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/admin', [UserController::class, 'createAdmin'])->name('users.create-admin');
        Route::post('/users/{user}/approve', [UserController::class, 'approveInstructor'])->name('users.approve');
        Route::post('/users/{user}/reject', [UserController::class, 'rejectInstructor'])->name('users.reject');
        Route::patch('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
        Route::patch('/users/{user}/reactivate', [UserController::class, 'reactivate'])->name('users.reactivate');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::resource('courses', CourseController::class)->except(['show']);
        Route::patch('/courses/{course}/publish', [CourseController::class, 'publish'])->name('courses.publish');
        Route::patch('/courses/{course}/archive', [CourseController::class, 'archive'])->name('courses.archive');
        Route::get('/courses/{course}/students', [CourseController::class, 'students'])->name('courses.students');

        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
        Route::patch('/suggestions/{suggestion}/approve', [SuggestionController::class, 'approve'])->name('suggestions.approve');
        Route::patch('/suggestions/{suggestion}/reject', [SuggestionController::class, 'reject'])->name('suggestions.reject');
        Route::post('/suggestions/{suggestion}/convert', [SuggestionController::class, 'convert'])->name('suggestions.convert');
    });
