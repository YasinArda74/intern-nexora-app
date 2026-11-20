<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory(10)->create();

        $categories->each(function (Category $category) {
            $subcategories = Category::factory(2)->create();
            $parents = Category::factory(2)->create();

            $category->children()->attach($subcategories);
            $category->parents()->attach($parents);
        });
    }
}
