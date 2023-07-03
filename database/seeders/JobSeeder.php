<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jobs = Job::factory(10)->create();

        foreach ($jobs as $job) {
            Image::factory(10)->create([
                'imageable_id' => $job->id,
                'imageable_type' => Job::class,
            ]);
        }
    }
}
