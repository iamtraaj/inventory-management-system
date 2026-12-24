<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Electronics',
                'name' => 'Wireless Mouse',
                'sku' => 'ELEC-001',
                'cost_price' => 350.00,
                'sale_price' => 500.00,
                'stock_qty' => 25,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Electronics',
                'name' => 'USB Keyboard',
                'sku' => 'ELEC-002',
                'cost_price' => 450.00,
                'sale_price' => 650.00,
                'stock_qty' => 18,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Stationery',
                'name' => 'A4 Notebook',
                'sku' => 'STAT-001',
                'cost_price' => 40.00,
                'sale_price' => 60.00,
                'stock_qty' => 50,
                'reorder_level' => 10,
            ],
            [
                'category' => 'Stationery',
                'name' => 'Blue Ball Pen',
                'sku' => 'STAT-002',
                'cost_price' => 5.00,
                'sale_price' => 10.00,
                'stock_qty' => 100,
                'reorder_level' => 20,
            ],
            [
                'category' => 'Groceries',
                'name' => 'Sugar 1kg',
                'sku' => 'GROC-001',
                'cost_price' => 42.00,
                'sale_price' => 50.00,
                'stock_qty' => 30,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Household',
                'name' => 'Dishwash Liquid',
                'sku' => 'HOME-001',
                'cost_price' => 70.00,
                'sale_price' => 95.00,
                'stock_qty' => 4,
                'reorder_level' => 5,
            ],
            [
                'category' => 'Accessories',
                'name' => 'Phone Charging Cable',
                'sku' => 'ACC-001',
                'cost_price' => 80.00,
                'sale_price' => 120.00,
                'stock_qty' => 3,
                'reorder_level' => 5,
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where(
                'name',
                $product['category']
            )->firstOrFail();

            Product::updateOrCreate(
                ['sku' => $product['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'cost_price' => $product['cost_price'],
                    'sale_price' => $product['sale_price'],
                    'stock_qty' => $product['stock_qty'],
                    'reorder_level' => $product['reorder_level'],
                ]
            );
        }
    }
}
