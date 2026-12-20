<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'user_id' => User::factory()->student(),
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->optional()->sentence(15),
        ];
    }
}
