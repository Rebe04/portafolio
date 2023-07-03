<?php

namespace Database\Factories;

use App\Models\PostCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->unique()->sentence();
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'extract' => $this->faker->text(250),
            'content' => $this->faker->text(2000),
            'principal_idea' => $this->faker->text(50),
            'status' => $this->faker->randomElement([1,2]),
            'post_category_id' => PostCategory::all()->random()->id,
            'user_id' => User::all()->random()->id,
        ];
    }
}
