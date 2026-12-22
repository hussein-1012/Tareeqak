<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = (string) config('tareeqak.admin.email');
        $adminName = (string) config('tareeqak.admin.name');
        $adminPassword = (string) config('tareeqak.admin.password');

        User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
                'role' => Role::Admin,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
                'headline' => 'Platform Administrator',
            ]
        );

        $this->call(CourseCatalogSeeder::class);

        if (app()->isLocal()) {
            $this->call(DemoSeeder::class);
        }
    }
}
