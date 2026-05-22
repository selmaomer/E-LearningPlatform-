<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Courses>
 */
class CourseFactory extends Factory
{
        protected $model = Course::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       $title = $this->faker->unique()->sentence(3);

        return [
             'title' => fake()->sentence(),
            'slug' => Str::slug(fake()->unique()->sentence()),
            'short_description' => fake()->text(150),
            'description' => fake()->paragraph(5),
            'level' => fake()->randomElement(['beginner','intermediate','advanced']),
            'language' => 'English',
            'price' => fake()->numberBetween(0, 100),
            'status' => 'draft',
            'thumbnail' => null,
            'duration_hours' => fake()->numberBetween(0, 40),
            'duration_minutes' => fake()->randomElement([0, 15, 30, 45]),
        ];
    }
}

