<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        $project = $this->faker->unique()->sentence();

        return [
            'client_name' => $this->faker->name(20),
            'project_name' => $project,
            'slug' => Str::slug($project),
            'description' => $this->faker->text(1000),
            'research' => $this->faker->text(400),
            'wireframing' => $this->faker->text(400),
            'design' => $this->faker->text(400),
            'development' => $this->faker->text(400),
            'final_delivery' => $this->faker->text(600),
            'created' => $this->faker->date('Y-m-d', 'now'),
            'budget' => $this->faker->numberBetween(500, 5000),
            'duration' => $this->faker->word(12),
            'technologies' => $this->faker->text(30),
            'demo_link' => '#',
            'service_category_id' => ServiceCategory::all()->random()->id,
        ];
    }
}
