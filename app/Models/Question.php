<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory;
    public function definition()
    {
       /* return [
            'quiz_id' => Quiz::factory(), // references the model factory
            'type' => $this->faker->randomElement(['mcq','true_false']),
            'question' => $this->faker->sentence(),
            // ...options & answer
        ];*/

    }
    

}
