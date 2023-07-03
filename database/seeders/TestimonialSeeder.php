<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $testimonials = Testimonial::factory(5)->create();

        foreach ($testimonials as $testimonial) {
            Image::factory(1)->create([
                'imageable_id' => $testimonial->id,
                'imageable_type' => Testimonial::class,
            ]);
        }
    }
}
