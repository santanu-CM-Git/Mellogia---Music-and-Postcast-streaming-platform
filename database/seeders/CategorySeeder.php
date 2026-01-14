<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Pop', 'description' => 'Popular music', 'sort_order' => 1],
            ['name' => 'Rock', 'description' => 'Rock music', 'sort_order' => 2],
            ['name' => 'Hip-Hop', 'description' => 'Hip-Hop and Rap music', 'sort_order' => 3],
            ['name' => 'R&B', 'description' => 'Rhythm and Blues', 'sort_order' => 4],
            ['name' => 'Country', 'description' => 'Country music', 'sort_order' => 5],
            ['name' => 'Electronic', 'description' => 'Electronic and Dance music', 'sort_order' => 6],
            ['name' => 'Jazz', 'description' => 'Jazz music', 'sort_order' => 7],
            ['name' => 'Classical', 'description' => 'Classical music', 'sort_order' => 8],
            ['name' => 'Reggae', 'description' => 'Reggae music', 'sort_order' => 9],
            ['name' => 'Metal', 'description' => 'Metal music', 'sort_order' => 10],
            ['name' => 'Folk', 'description' => 'Folk music', 'sort_order' => 11],
            ['name' => 'Blues', 'description' => 'Blues music', 'sort_order' => 12],
            ['name' => 'Other', 'description' => 'Other genres', 'sort_order' => 99],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
