<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

            
         $type = $this->faker->randomElement(['mcq','true_false']);

        return [
            'quiz_id' => Quiz::factory(), // ✅ references QuizFactory
            'type' => $type,
            'question' => $this->faker->sentence(),
            'options' => $type === 'mcq'
                ? json_encode([
                    $this->faker->word(),
                    $this->faker->word(),
                    $this->faker->word(),
                    $this->faker->word(),
                ])
                : null,
            'answer' => $type === 'mcq'
                ? 0
                : $this->faker->boolean(),
        ];
    }
}