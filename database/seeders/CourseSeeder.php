<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'topic_id' => 2,
                'language_id' => 1,
                'created_by_id' => 1,
                'title' => 'Pemrograman Web dengan Laravel',
                'description' => 'Pelajari cara membuat aplikasi web modern menggunakan framework Laravel dari dasar hingga mahir. Materi mencakup routing, eloquent ORM, authentication, dan deployment.',
                'short_description' => 'Belajar Laravel dari dasar hingga mahir',
                'price' => 500000.00,
                'discount_rate' => 20.00,
                'thumbnail_url' => 'https://via.placeholder.com/300x200?text=Laravel+Course',
                'level' => 'INTERMEDIATE'
            ],
            [
                'topic_id' => 2,
                'language_id' => 2,
                'created_by_id' => 1,
                'title' => 'Complete React Developer Course',
                'description' => 'Master React.js by building real-world projects. Learn hooks, context API, Redux, and modern React patterns with hands-on practice.',
                'short_description' => 'Build modern web apps with React',
                'price' => 750000.00,
                'discount_rate' => 15.00,
                'thumbnail_url' => 'https://via.placeholder.com/300x200?text=React+Course',
                'level' => 'BEGINNER'
            ],
            [
                'topic_id' => 3,
                'language_id' => 1,
                'created_by_id' => 1,
                'title' => 'Flutter Mobile App Development',
                'description' => 'Bangun aplikasi mobile untuk iOS dan Android menggunakan Flutter. Pelajari widget, state management, API integration, dan publikasi app.',
                'short_description' => 'Buat aplikasi mobile dengan Flutter',
                'price' => 650000.00,
                'discount_rate' => 25.00,
                'thumbnail_url' => 'https://via.placeholder.com/300x200?text=Flutter+Course',
                'level' => 'INTERMEDIATE'
            ],
            [
                'topic_id' => 5,
                'language_id' => 2,
                'created_by_id' => 1,
                'title' => 'UI/UX Design Masterclass',
                'description' => 'Learn the complete process of UI/UX design from research to prototyping. Master Figma and industry-standard design practices.',
                'short_description' => 'Complete UI/UX design course',
                'price' => 450000.00,
                'discount_rate' => 0.00,
                'thumbnail_url' => 'https://via.placeholder.com/300x200?text=UIUX+Course',
                'level' => 'ALL LEVEL'
            ],
            [
                'topic_id' => 6,
                'language_id' => 1,
                'created_by_id' => 1,
                'title' => 'Digital Marketing untuk Pemula',
                'description' => 'Pelajari strategi digital marketing modern termasuk SEO, social media marketing, content marketing, dan analytics untuk mengembangkan bisnis online Anda.',
                'short_description' => 'Kuasai digital marketing dari nol',
                'price' => 350000.00,
                'discount_rate' => 30.00,
                'thumbnail_url' => 'https://via.placeholder.com/300x200?text=Marketing+Course',
                'level' => 'BEGINNER'
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
