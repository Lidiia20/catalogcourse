<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Topic;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            [
                'name' => 'Programming',
                'description' => 'Programming and coding courses',
                'parent_id' => null
            ],
            [
                'name' => 'Web Development',
                'description' => 'Web development courses including frontend and backend',
                'parent_id' => 1
            ],
            [
                'name' => 'Mobile Development',
                'description' => 'Mobile app development for iOS and Android',
                'parent_id' => 1
            ],
            [
                'name' => 'Data Science',
                'description' => 'Data science, machine learning, and AI courses',
                'parent_id' => null
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'User interface and user experience design',
                'parent_id' => null
            ],
            [
                'name' => 'Digital Marketing',
                'description' => 'Digital marketing and social media strategies',
                'parent_id' => null
            ],
        ];

        foreach ($topics as $topic) {
            Topic::create($topic);
        }
    }
}