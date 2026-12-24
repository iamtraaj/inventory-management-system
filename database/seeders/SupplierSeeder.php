<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Tech World Distributors',
                'phone' => '9876543210',
                'email' => 'techworld@example.com',
                'address' => 'New Delhi, India',
            ],
            [
                'name' => 'Office Supplies Hub',
                'phone' => '9876543211',
                'email' => 'officehub@example.com',
                'address' => 'Delhi, India',
            ],
            [
                'name' => 'Daily Needs Wholesale',
                'phone' => '9876543212',
                'email' => 'dailyneeds@example.com',
                'address' => 'Noida, Uttar Pradesh, India',
            ],
            [
                'name' => 'Home Essentials Traders',
                'phone' => '9876543213',
                'email' => 'homeessentials@example.com',
                'address' => 'Gurugram, Haryana, India',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['name' => $supplier['name']],
                [
                    'phone' => $supplier['phone'],
                    'email' => $supplier['email'],
                    'address' => $supplier['address'],
                ]
            );
        }
    }
}
