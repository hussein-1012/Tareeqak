<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => Role::Student,
            'status' => UserStatus::Active,
            'phone' => fake()->optional()->phoneNumber(),
            'bio' => fake()->optional()->sentence(12),
            'headline' => null,
            'avatar_path' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (): array => [
            'role' => Role::Admin,
            'status' => UserStatus::Active,
        ]);
    }

    public function instructor(): static
    {
        return $this->state(fn (): array => [
            'role' => Role::Instructor,
            'status' => UserStatus::Active,
            'headline' => fake()->jobTitle(),
        ]);
    }

    public function pendingInstructor(): static
    {
        return $this->state(fn (): array => [
            'role' => Role::Instructor,
            'status' => UserStatus::Pending,
            'headline' => fake()->jobTitle(),
        ]);
    }

    public function student(): static
    {
        return $this->state(fn (): array => [
            'role' => Role::Student,
            'status' => UserStatus::Active,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (): array => [
            'status' => UserStatus::Suspended,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (): array => [
            'email_verified_at' => null,
        ]);
    }
}
