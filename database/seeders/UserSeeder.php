<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Esteban Benitez',
            'email' => 'estebanbenitez1996@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('123456789'),
            'remember_token' => Str::random(10),
            'title' => 'Desarrollador Web',
            'about_me' => 'Ingeniero de Sistemas, Desarrollador Web Full Stack, Laravel, MERN. Enamorado de la web, del código y de mi trabajo',
            'facebook' => '#',
            'Instagram' => '#',
            'twitter' => '#',
            'linkedin' => '#',
            'github' => '#',
            'telefono' => '#',
            'whatsapp' => '#',
        ]);


        User::factory(20)->create();
    }
}
