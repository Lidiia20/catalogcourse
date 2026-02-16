<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Admin User
        User::create([
            'name' => 'Admin Lidia',
            'email' => 'admin@catalog.com',
            'password' => bcrypt('admin123'),
            'role' => 'ADMIN'
        ]);

        // 2. Buat User Biasa
        User::create([
            'name' => 'Naura User',
            'email' => 'naura@catalog.com',
            'password' => bcrypt('naura123'),
            'role' => 'USER'
        ]);

        // 3. Buat Languages
        $this->call([
            LanguageSeeder::class,
        ]);

        // 4. Buat Topics
        $this->call([
            TopicSeeder::class,
        ]);

        // 5. Buat Courses
        $this->call([
            CourseSeeder::class,
        ]);
    }
}