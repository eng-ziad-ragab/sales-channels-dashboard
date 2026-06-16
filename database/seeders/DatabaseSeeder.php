<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'), 
            ]
        );

        $products = [
            ['name' => 'Wireless Mouse', 'sku' => 'PROD-MOUSE-01', 'price' => 25.00, 'stock_quantity' => 100],
            ['name' => 'Mechanical Keyboard', 'sku' => 'PROD-KEY-02', 'price' => 85.00, 'stock_quantity' => 50],
            ['name' => 'Gaming Monitor 24"', 'sku' => 'PROD-MON-03', 'price' => 199.99, 'stock_quantity' => 30],
            ['name' => 'USB-C Hub Multiport', 'sku' => 'PROD-HUB-04', 'price' => 45.50, 'stock_quantity' => 120],
            ['name' => 'Bluetooth Headphones', 'sku' => 'PROD-HP-05', 'price' => 60.00, 'stock_quantity' => 80],
        ];

        $createdProducts = [];
        foreach ($products as $prod) {
            $createdProducts[] = Product::updateOrCreate(
                ['sku' => $prod['sku']], 
                $prod
            );
        }

        Order::query()->delete(); 

        $channels = ['Website', 'Amazon', 'Shopify', 'B2B Retail'];
        $statuses = ['completed', 'pending', 'cancelled'];
        $customers = [
            ['name' => 'Ahmed Ali', 'email' => 'ahmed@example.com'],
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Sarah Smith', 'email' => 'sarah@example.com'],
            ['name' => 'Mostafa Ziad', 'email' => 'mostafa@example.com'],
        ];

        for ($i = 1; $i <= 20; $i++) {
            $customer = $customers[array_rand($customers)];
            
            $order = Order::create([
                'order_number' => 'ORD-SEED-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'sales_channel' => $channels[array_rand($channels)],
                'status' => $statuses[array_rand($statuses)],
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'total_amount' => 0, 
            ]);

            $totalAmount = 0;
            $randomProducts = array_rand($createdProducts, rand(1, 3));
            $randomProducts = is_array($randomProducts) ? $randomProducts : [$randomProducts];

            foreach ($randomProducts as $productIndex) {
                $product = $createdProducts[$productIndex];
                $qty = rand(1, 4);
                $itemPrice = $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $itemPrice,
                ]);

                $totalAmount += ($itemPrice * $qty);
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }
}