<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\CourseInstructorStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $courses = Course::query()
            ->published()
            ->select(['id', 'title'])
            ->orderBy('title')
            ->get();

        return view('auth.register', compact('courses'));
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = Role::from($validated['role']);

        $user = DB::transaction(function () use ($validated, $role): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $role,
                'status' => $role === Role::Instructor ? UserStatus::Pending : UserStatus::Active,
                'headline' => $role === Role::Instructor ? ($validated['headline'] ?? null) : null,
            ]);

            if ($role === Role::Instructor && ! empty($validated['course_ids'])) {
                $publishedIds = Course::query()
                    ->published()
                    ->whereIn('id', $validated['course_ids'])
                    ->pluck('id');

                $syncData = $publishedIds->mapWithKeys(fn (int $id): array => [
                    $id => ['status' => CourseInstructorStatus::Pending->value],
                ])->all();

                $user->teachingCourses()->syncWithoutDetaching($syncData);
            }

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('verification.notice')
            ->with('status', 'Account created! Please verify your email address.');
    }
}
