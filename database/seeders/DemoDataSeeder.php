<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            mt_srand(20261226);

            /*
            |--------------------------------------------------------------------------
            | 1. Users
            |--------------------------------------------------------------------------
            */

            $admin = User::updateOrCreate(
                ['email' => 'admin@inventory.test'],
                [
                    'name' => 'System Admin',
                    'password' => 'Admin@12345',
                    'role' => 'admin',
                    'is_active' => true,
                ]
            );

            $staffAccounts = [
                [
                    'name' => 'Shop Staff',
                    'email' => 'staff@inventory.test',
                ],
                [
                    'name' => 'Aarav Sharma',
                    'email' => 'staff01@inventory.test',
                ],
                [
                    'name' => 'Priya Verma',
                    'email' => 'staff02@inventory.test',
                ],
                [
                    'name' => 'Rahul Mehta',
                    'email' => 'staff03@inventory.test',
                ],
                [
                    'name' => 'Neha Kapoor',
                    'email' => 'staff04@inventory.test',
                ],
            ];

            $staffUsers = [];

            foreach ($staffAccounts as $account) {
                $staffUsers[] = User::updateOrCreate(
                    ['email' => $account['email']],
                    [
                        'name' => $account['name'],
                        'password' => 'Staff@12345',
                        'role' => 'staff',
                        'is_active' => true,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Categories
            |--------------------------------------------------------------------------
            */

            $categoryData = [
                'Electronics' => 'Electronic devices and consumer electronics.',
                'Stationery' => 'School, office and writing supplies.',
                'Groceries' => 'Daily-use grocery and food products.',
                'Household' => 'Cleaning and household essentials.',
                'Accessories' => 'Computer, mobile and general accessories.',
                'Kitchenware' => 'Kitchen tools and cooking essentials.',
                'Personal Care' => 'Personal hygiene and grooming products.',
                'Electricals' => 'Electrical fittings and accessories.',
                'Toys and Games' => 'Toys, games and recreational products.',
                'Beverages' => 'Packaged drinks and beverage products.',
            ];

            $categories = [];

            foreach ($categoryData as $name => $description) {
                $categories[$name] = Category::create([
                    'name' => $name,
                    'description' => $description,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Suppliers
            |--------------------------------------------------------------------------
            */

            $supplierNames = [
                'North Star Distributors',
                'Metro Wholesale Traders',
                'Prime Tech Supplies',
                'City Stationery Mart',
                'Fresh Basket Wholesale',
                'Home Comfort Traders',
                'Digital Accessories Hub',
                'Kitchen Pro Suppliers',
                'Daily Essentials Depot',
                'Bright Electrical Traders',
                'Playtime Distributors',
                'Refresh Beverage Supply',
            ];

            $suppliers = [];

            foreach ($supplierNames as $index => $name) {
                $number = $index + 1;

                $suppliers[] = Supplier::create([
                    'name' => $name,
                    'phone' => '900000' . str_pad((string) $number, 4, '0', STR_PAD_LEFT),
                    'email' => 'supplier' . $number . '@example.com',
                    'address' => 'Commercial Market, Sector ' . (10 + $number) . ', Gurugram, Haryana, India',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Products
            |--------------------------------------------------------------------------
            */

            $catalogue = [
                'Electronics' => [
                    ['Wireless Mouse', 350, 499, 20],
                    ['USB Keyboard', 450, 649, 20],
                    ['Bluetooth Headphones', 850, 1199, 15],
                    ['Wi-Fi Router', 1250, 1699, 12],
                    ['Power Bank 10000mAh', 700, 999, 15],
                ],
                'Stationery' => [
                    ['A4 Notebook', 35, 55, 40],
                    ['Blue Ball Pen Pack', 40, 65, 35],
                    ['Permanent Marker', 18, 30, 30],
                    ['Office File Folder', 22, 38, 25],
                    ['A4 Copier Paper Ream', 210, 275, 20],
                ],
                'Groceries' => [
                    ['Sugar 1kg', 42, 50, 30],
                    ['Rice 5kg', 260, 325, 15],
                    ['Wheat Flour 5kg', 190, 235, 15],
                    ['Cooking Oil 1L', 115, 145, 20],
                    ['Tea Pack 500g', 180, 225, 15],
                ],
                'Household' => [
                    ['Dishwash Liquid 500ml', 65, 90, 20],
                    ['Floor Cleaner 1L', 85, 115, 15],
                    ['Laundry Detergent 1kg', 95, 125, 20],
                    ['Garbage Bags Pack', 45, 65, 25],
                    ['Cleaning Sponge Pack', 25, 40, 25],
                ],
                'Accessories' => [
                    ['Phone Charging Cable', 75, 119, 25],
                    ['Mobile Phone Stand', 90, 149, 15],
                    ['Laptop Sleeve', 280, 399, 10],
                    ['USB Flash Drive 32GB', 260, 349, 15],
                    ['HDMI Cable 2m', 120, 179, 15],
                ],
                'Kitchenware' => [
                    ['Stainless Steel Bottle', 180, 249, 15],
                    ['Non-stick Frying Pan', 420, 599, 10],
                    ['Plastic Storage Container Set', 160, 229, 15],
                    ['Kitchen Knife Set', 250, 349, 10],
                    ['Measuring Cup Set', 95, 145, 15],
                ],
                'Personal Care' => [
                    ['Bath Soap Pack', 85, 115, 25],
                    ['Shampoo 340ml', 145, 189, 20],
                    ['Toothpaste 150g', 75, 99, 25],
                    ['Hand Wash 250ml', 65, 89, 20],
                    ['Hair Comb', 25, 40, 20],
                ],
                'Electricals' => [
                    ['LED Bulb 9W', 55, 79, 30],
                    ['Extension Board 4 Socket', 260, 349, 15],
                    ['Electrical Switch', 35, 55, 25],
                    ['Power Plug Top', 25, 39, 25],
                    ['Insulation Tape', 18, 30, 30],
                ],
                'Toys and Games' => [
                    ['Building Blocks Set', 220, 299, 10],
                    ['Playing Cards', 35, 55, 20],
                    ['Soft Toy Small', 150, 219, 10],
                    ['Puzzle Game', 180, 249, 10],
                    ['Cricket Tennis Ball', 35, 55, 20],
                ],
                'Beverages' => [
                    ['Mineral Water 1L Case', 120, 160, 20],
                    ['Fruit Juice Pack', 20, 30, 30],
                    ['Instant Coffee 100g', 125, 165, 15],
                    ['Green Tea Pack', 95, 135, 15],
                    ['Soft Drink 750ml', 32, 45, 25],
                ],
            ];

            $products = [];

            foreach ($catalogue as $categoryName => $items) {
                $prefixes = [
                    'Electronics' => 'ELCT',
                    'Stationery' => 'STAT',
                    'Groceries' => 'GROC',
                    'Household' => 'HOME',
                    'Accessories' => 'ACCE',
                    'Kitchenware' => 'KICH',
                    'Personal Care' => 'PERS',
                    'Electricals' => 'ELEC',
                    'Toys and Games' => 'TOYS',
                    'Beverages' => 'BEVG',
                ];

                $prefix = $prefixes[$categoryName];

                foreach ($items as $index => $item) {
                    $sku = $prefix . '-' . str_pad(
                        (string) ($index + 1),
                        3,
                        '0',
                        STR_PAD_LEFT
                    );

                    $products[] = Product::create([
                        'category_id' => $categories[$categoryName]->id,
                        'name' => $item[0],
                        'sku' => $sku,
                        'cost_price' => $item[1],
                        'sale_price' => $item[2],
                        'stock_qty' => 0,
                        'reorder_level' => $item[3],
                    ]);
                }
            }

            // Keep one shared product model instance per product ID.
            $productsById = [];

            foreach ($products as $product) {
                $productsById[$product->id] = $product;
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Purchase Transactions
            |--------------------------------------------------------------------------
            */

            $purchaseRecords = [];
            $purchaseStart = Carbon::parse('2026-07-01');

            for ($i = 1; $i <= 150; $i++) {
                $date = $purchaseStart->copy()->addDays(intdiv($i - 1, 2));
                $timestamp = $date->copy()->setTime(
                    9 + ((($i - 1) % 2) * 3),
                    15,
                    0
                );

                $purchase = Purchase::create([
                    'supplier_id' => $suppliers[array_rand($suppliers)]->id,
                    'user_id' => $admin->id,
                    'reference_no' => 'DEMO-PUR-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'purchase_date' => $date->toDateString(),
                    'total' => 0,
                    'status' => 'completed',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                $selectedProducts = $products;
                shuffle($selectedProducts);
                $selectedProducts = array_slice($selectedProducts, 0, 4);

                $total = 0;

                foreach ($selectedProducts as $product) {
                    $quantity = mt_rand(10, 25);
                    $unitCost = (float) $product->cost_price;
                    $subtotal = round($quantity * $unitCost, 2);

                    $product->stock_qty += $quantity;
                    $product->save();

                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_cost' => $unitCost,
                        'subtotal' => $subtotal,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type' => 'purchase',
                        'quantity_change' => $quantity,
                        'balance_after' => $product->stock_qty,
                        'source_type' => 'purchase',
                        'source_id' => $purchase->id,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);

                    $total += $subtotal;
                }

                $purchase->update(['total' => $total]);

                $purchaseRecords[] = $purchase;
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Cancel Five Purchases
            |--------------------------------------------------------------------------
            */

            $purchaseCancellationTime = Carbon::parse('2026-09-16 10:00:00');

            foreach (array_slice($purchaseRecords, 0, 5) as $purchase) {
                foreach ($purchase->items as $item) {
                    $product = $productsById[$item->product_id];

                    if ($product->stock_qty < $item->quantity) {
                        throw new \RuntimeException(
                            'Demo purchase cancellation would create negative stock.'
                        );
                    }

                    $product->stock_qty -= $item->quantity;
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $admin->id,
                        'type' => 'purchase_cancellation',
                        'quantity_change' => -$item->quantity,
                        'balance_after' => $product->stock_qty,
                        'source_type' => 'purchase',
                        'source_id' => $purchase->id,
                        'created_at' => $purchaseCancellationTime,
                        'updated_at' => $purchaseCancellationTime,
                    ]);
                }

                $purchase->update(['status' => 'cancelled']);

                $purchaseCancellationTime->addMinutes(2);
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Sales Transactions
            |--------------------------------------------------------------------------
            */

            $customerNames = [
                'Amit Enterprises',
                'Sharma Retail Store',
                'City Corner Shop',
                'Modern Office Supplies',
                'Green Valley Mart',
                'Sunrise General Store',
                'Bright Future Traders',
                'Metro Retail Solutions',
                'Royal Stationery House',
                'Smart Choice Distributors',
                'Urban Daily Needs',
                'Classic Home Store',
                'New Town Supermarket',
                'Galaxy Business Supplies',
                'Evergreen Retailers',
                'Blue Sky Enterprises',
                'Prime Family Store',
                'Central Market Traders',
                'Happy Home Supplies',
                'Value Point Retail',
            ];

            $saleStart = Carbon::parse('2026-10-01');
            $saleRecords = [];

            for ($i = 1; $i <= 295; $i++) {
                $date = $saleStart->copy()->addDays(intdiv($i - 1, 4));
                $timestamp = $date->copy()->setTime(10, 0, 0)
                    ->addMinutes((($i - 1) % 4) * 30);

                $availableProducts = array_values(array_filter(
                    $products,
                    fn($product) => $product->stock_qty > 0
                ));

                if (count($availableProducts) < 3) {
                    throw new \RuntimeException(
                        'Insufficient stock to generate demo sales.'
                    );
                }

                shuffle($availableProducts);
                $selectedProducts = array_slice($availableProducts, 0, 3);

                $staff = $staffUsers[array_rand($staffUsers)];

                $sale = Sale::create([
                    'user_id' => $staff->id,
                    'invoice_no' => 'DEMO-INV-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'customer_name' => $customerNames[array_rand($customerNames)],
                    'sale_date' => $date->toDateString(),
                    'total' => 0,
                    'status' => 'completed',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                $total = 0;

                foreach ($selectedProducts as $product) {
                    $quantity = min(mt_rand(1, 4), $product->stock_qty);
                    $unitPrice = (float) $product->sale_price;
                    $subtotal = round($quantity * $unitPrice, 2);

                    $product->stock_qty -= $quantity;
                    $product->save();

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $staff->id,
                        'type' => 'sale',
                        'quantity_change' => -$quantity,
                        'balance_after' => $product->stock_qty,
                        'source_type' => 'sale',
                        'source_id' => $sale->id,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);

                    $total += $subtotal;
                }

                $sale->update(['total' => $total]);

                /*
                 * Cancel selected sales and reverse their stock movements.
                 */
                if ($i % 40 === 0) {
                    foreach ($sale->items as $item) {
                        $product = $productsById[$item->product_id];

                        $product->stock_qty += $item->quantity;
                        $product->save();

                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => $admin->id,
                            'type' => 'sale_cancellation',
                            'quantity_change' => $item->quantity,
                            'balance_after' => $product->stock_qty,
                            'source_type' => 'sale',
                            'source_id' => $sale->id,
                            'created_at' => $timestamp->copy()->addMinutes(2),
                            'updated_at' => $timestamp->copy()->addMinutes(2),
                        ]);
                    }

                    $sale->update(['status' => 'cancelled']);
                }

                $saleRecords[] = $sale;
            }

            /*
            |--------------------------------------------------------------------------
            | 8. Five Bulk Sales to Demonstrate Low Stock
            |--------------------------------------------------------------------------
            */

            for ($i = 0; $i < 5; $i++) {
                $product = $products[$i];

                $quantity = max(
                    1,
                    $product->stock_qty - 10
                );

                if ($quantity > $product->stock_qty) {
                    throw new \RuntimeException(
                        'Invalid quantity in final demo sale.'
                    );
                }

                $date = Carbon::parse('2026-12-20')->addDays($i);
                $timestamp = $date->copy()->setTime(14, 0, 0);
                $staff = $staffUsers[$i];

                $sale = Sale::create([
                    'user_id' => $staff->id,
                    'invoice_no' => 'DEMO-BULK-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                    'customer_name' => $customerNames[$i],
                    'sale_date' => $date->toDateString(),
                    'total' => 0,
                    'status' => 'completed',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                $unitPrice = (float) $product->sale_price;
                $subtotal = round($quantity * $unitPrice, 2);

                $product->stock_qty -= $quantity;
                $product->save();

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $staff->id,
                    'type' => 'sale',
                    'quantity_change' => -$quantity,
                    'balance_after' => $product->stock_qty,
                    'source_type' => 'sale',
                    'source_id' => $sale->id,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                $sale->update(['total' => $subtotal]);
            }

            $this->command->info('Demo dataset created successfully.');
            $this->command->info('Users: 1 Admin and 5 Staff.');
            $this->command->info('Categories: 10 | Suppliers: 12 | Products: 50.');
            $this->command->info('Purchases: 150 | Sales: 300.');
        });
    }
}
