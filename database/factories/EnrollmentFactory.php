<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        
            return [
             'user_id' => User::factory()->state(['role' => 'student']),
        'course_id' => Course::factory(),
        'progress' => $this->faker->numberBetween(0, 100),
        'status' => $this->faker->randomElement(['active','completed']),
        'completed_at' => $this->faker->optional()->dateTime(),
        ];
        
    }
}
        
