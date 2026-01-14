<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['name' => 'English', 'code' => 'en', 'is_active' => true, 'sort_order' => 1],
            ['name' => 'Spanish', 'code' => 'es', 'is_active' => true, 'sort_order' => 2],
            ['name' => 'French', 'code' => 'fr', 'is_active' => true, 'sort_order' => 3],
            ['name' => 'German', 'code' => 'de', 'is_active' => true, 'sort_order' => 4],
            ['name' => 'Italian', 'code' => 'it', 'is_active' => true, 'sort_order' => 5],
            ['name' => 'Portuguese', 'code' => 'pt', 'is_active' => true, 'sort_order' => 6],
            ['name' => 'Hindi', 'code' => 'hi', 'is_active' => true, 'sort_order' => 7],
            ['name' => 'Chinese', 'code' => 'zh', 'is_active' => true, 'sort_order' => 8],
            ['name' => 'Japanese', 'code' => 'ja', 'is_active' => true, 'sort_order' => 9],
            ['name' => 'Korean', 'code' => 'ko', 'is_active' => true, 'sort_order' => 10],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(
                ['name' => $language['name']],
                $language
            );
        }
    }
}
