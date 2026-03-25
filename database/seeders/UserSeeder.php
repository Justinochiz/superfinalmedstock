<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use App\Models\User;
use App\Models\Customer;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
       
       
        User::updateOrCreate(
            ['email' => 'tomonjustine74@gmail.com'],
            [
                'name' => 'Tomon Justine',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'email_verified_at' => now(), // Auto-verify admin
                'photo_path' => 'images/justine.jpg', // path relative to public/
            ]
        );

        User::updateOrCreate(
            ['email' => 'Shyr1@gmail.com'],
            [
                'name' => 'Shyrnicole',
                'password' => bcrypt('password'),
                'role' => 'user',
                'email_verified_at' => now(), // Auto-verify admin
                'photo_path' => 'images/shyr.jpg', // path relative to public/
            ]
        );
    }
}
