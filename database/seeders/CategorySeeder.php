<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and accessories',
            ],
            [
                'name' => 'Stationery',
                'description' => 'Office and school stationery supplies',
            ],
            [
                'name' => 'Groceries',
                'description' => 'Daily-use grocery products',
            ],
            [
                'name' => 'Household',
                'description' => 'Household goods and cleaning products',
            ],
            [
                'name' => 'Accessories',
                'description' => 'General accessories and related items',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
