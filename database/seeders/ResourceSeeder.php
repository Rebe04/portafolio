<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Resource;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $resources = Resource::factory(20)->create();

        foreach ($resources as $resource) {
            Image::factory(1)->create([
                'imageable_id' => $resource->id,
                'imageable_type' => Resource::class,
            ]);
        }
    }
}
