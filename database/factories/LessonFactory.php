<?php

namespace Database\Factories;

use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
             $type = $this->faker->randomElement(['video','article','quiz']);         
        return [
            'section_id' => Section::factory(),
            'title' => $this->faker->sentence(4),
            'type' => $type,
            'content' => $type !== 'video' ? $this->faker->paragraphs(3, true) : null,
            'video_url' => $type === 'video' ? $this->faker->url() : null,
            'duration' => $this->faker->numberBetween(5, 60),
            'is_preview' => $this->faker->boolean(20),
            'order' => $this->faker->numberBetween(1, 20),
        ];
        
    }
}
