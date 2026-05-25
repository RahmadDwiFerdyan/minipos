<?php

namespace Database\Seeders;
use App\Models\Category;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Coffee',
                'description' => 'Kategori minuman kopi',
            ],
            [
                'name' => 'Non-Coffee',
                'description' => 'Kategori minuman non-kopi',
            ],
            [
                'name' => 'Food',
                'description' => 'Kategori makanan',
            ],
            [
                'name' => 'Dessert',
                'description' => 'Kategori snack dan dessert',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
