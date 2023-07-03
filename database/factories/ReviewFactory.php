<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(20),
            'email' => $this->faker->email(),
            'comment' => $this->faker->text(200),
            'post_id' => Post::all()->random()->id,
        ];
    }
}
