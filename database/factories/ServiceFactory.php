<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        $name = $this->faker->unique()->text(10);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'icon' => $this->faker->randomElement(['fa-regular fa-window-restore', 'fa-solid fa-code', 'fa-solid fa-laptop-code', 'fa-solid fa-database']),
            'content' => $this->faker->text(150),
            'service_category_id' => ServiceCategory::all()->random()->id,
        ];
    }
}
