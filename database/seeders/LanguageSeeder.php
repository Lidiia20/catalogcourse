<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['name' => 'Indonesian'],
            ['name' => 'English'],
            ['name' => 'Mandarin'],
            ['name' => 'Japanese'],
            ['name' => 'Spanish'],
        ];

        foreach ($languages as $language) {
            Language::create($language);
        }
    }
}
