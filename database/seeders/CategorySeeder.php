<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Футболки', 'slug' => 't-shirts'],
            ['name' => 'Кроссовки', 'slug' => 'sneakers'],
            ['name' => 'Куртки', 'slug' => 'jackets'],
            ['name' => 'Худи', 'slug' => 'hoodies'],
            ['name' => 'Аксессуары', 'slug' => 'accessories'],
            ['name' => 'Джинсы', 'slug' => 'jeans'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}