<?php

namespace Database\Seeders;

use App\Models\ContactInfo;
use App\Models\ContactRequest;
use App\Models\PostCategory;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Skill;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Storage::deleteDirectory('portafolio');
        Storage::makeDirectory('portafolio');
        Storage::deleteDirectory('posts');
        Storage::makeDirectory('posts');
        Storage::deleteDirectory('profile-photos');
        Storage::makeDirectory('profile-photos');
        Storage::deleteDirectory('testimonials');
        Storage::makeDirectory('testimonials');

        $this->call(UserSeeder::class);
        PostCategory::factory(4)->create();
        Tag::factory(8)->create();
        $this->call(PostSeeder::class);
        ServiceCategory::factory(4)->create();
        Service::factory(6)->create();
        $this->call(JobSeeder::class);
        ContactInfo::factory(1)->create();
        ContactRequest::factory(1)->create();
        $this->call(TestimonialSeeder::class);
        Review::factory(20)->create();
        Skill::factory(6)->create();
        ResourceCategory::factory(4)->create();
        $this->call(ResourceSeeder::class);
    }
}
