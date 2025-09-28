<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $categories = Category::all();

        foreach (range(1, 20) as $index) {
            Book::create([
                'title'       => $faker->sentence(4),
                'author'      => $faker->name,
                'description' => $faker->paragraph,
                'isbn'        => $faker->isbn13,
                'status'      => $faker->randomElement(['available', 'borrowed']),
                'category_id' => $categories->random()->id,
            ]);
        }
    }
}
