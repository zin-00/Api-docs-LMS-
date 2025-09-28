<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Science', 'description' => 'Books about science and research'],
            ['name' => 'Technology', 'description' => 'Books on technology and innovation'],
            ['name' => 'History', 'description' => 'Historical books and records'],
            ['name' => 'Literature', 'description' => 'Novels, poems, and literary works'],
            ['name' => 'Education', 'description' => 'Books about learning and teaching'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
