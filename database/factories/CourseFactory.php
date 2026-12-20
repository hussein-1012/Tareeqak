<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'created_by' => User::factory()->instructor(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'summary' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'thumbnail_path' => null,
            'level' => fake()->randomElement(CourseLevel::cases()),
            'status' => CourseStatus::Published,
            'capacity' => fake()->optional(0.6)->numberBetween(10, 50),
            'starts_at' => now()->addDays(fake()->numberBetween(1, 14)),
            'ends_at' => now()->addDays(fake()->numberBetween(30, 90)),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => ['status' => CourseStatus::Published]);
    }

    public function pending(): static
    {
        return $this->state(fn (): array => ['status' => CourseStatus::Pending]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => ['status' => CourseStatus::Draft]);
    }

    public function archived(): static
    {
        return $this->state(fn (): array => ['status' => CourseStatus::Archived]);
    }
}
