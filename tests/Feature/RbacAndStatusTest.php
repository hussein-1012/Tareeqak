<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAndStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_can_access_only_their_own_dashboards(): void
    {
        $admin = User::factory()->admin()->create();
        $instructor = User::factory()->instructor()->create();
        $student = User::factory()->student()->create();

        $this->actingAs($student)->get('/student/dashboard')->assertOk();
        $this->actingAs($student)->get('/instructor/dashboard')->assertForbidden();
        $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();

        $this->actingAs($instructor)->get('/instructor/dashboard')->assertOk();
        $this->actingAs($instructor)->get('/student/dashboard')->assertForbidden();
        $this->actingAs($instructor)->get('/admin/dashboard')->assertForbidden();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/student/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/instructor/dashboard')->assertForbidden();
    }

    public function test_pending_instructor_is_redirected_to_pending_page(): void
    {
        $pending = User::factory()->pendingInstructor()->create();

        $this->actingAs($pending)
            ->get('/instructor/dashboard')
            ->assertRedirect(route('instructor.pending'));

        $this->actingAs($pending)
            ->get('/instructor/pending')
            ->assertOk()
            ->assertSee('Awaiting Admin Approval');
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::factory()->student()->suspended()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
