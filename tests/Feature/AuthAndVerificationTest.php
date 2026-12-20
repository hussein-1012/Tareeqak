<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CourseInstructorStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthAndVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_and_must_verify_email(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Ali Student',
            'email' => 'ali@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);

        $response->assertRedirect(route('verification.notice'));

        $user = User::query()->where('email', 'ali@example.com')->firstOrFail();
        $this->assertSame(Role::Student, $user->role);
        $this->assertSame(UserStatus::Active, $user->status);
        $this->assertNull($user->email_verified_at);

        Notification::assertSentTo($user, VerifyEmail::class);

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('verification.notice'));
    }

    public function test_instructor_registers_as_pending_with_requested_courses(): void
    {
        Notification::fake();

        $course = Course::factory()->published()->create();

        $this->post('/register', [
            'name' => 'Sara Instructor',
            'email' => 'sara@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'instructor',
            'headline' => 'Laravel Architect',
            'course_ids' => [$course->id],
        ])->assertRedirect(route('verification.notice'));

        $user = User::query()->where('email', 'sara@example.com')->firstOrFail();
        $this->assertSame(Role::Instructor, $user->role);
        $this->assertSame(UserStatus::Pending, $user->status);

        $this->assertDatabaseHas('course_instructor', [
            'course_id' => $course->id,
            'user_id' => $user->id,
            'status' => CourseInstructorStatus::Pending->value,
        ]);
    }

    public function test_admin_cannot_self_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Fake Admin',
            'email' => 'fakeadmin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'fakeadmin@example.com']);
    }
}
