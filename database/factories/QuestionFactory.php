<?php

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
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
            'quiz_id' => Quiz::factory(),
            'type' => $type,
            'question' => $this->faker->sentence(),
            'options' => $type === 'mcq'
                ? json_encode([
                    'A' => $this->faker->word(),
                    'B' => $this->faker->word(),
                    'C' => $this->faker->word(),
                    'D' => $this->faker->word(),
                ])
                : null,
            'correct_answer' => $type === 'mcq'
                ? $this->faker->randomElement(['A','B','C','D'])
                : $this->faker->randomElement(['true','false']),
            'points' => $this->faker->numberBetween(1, 5),
        ];
    }
}


