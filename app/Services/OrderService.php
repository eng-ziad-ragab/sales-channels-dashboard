<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    /**
     * معالجة وإنشاء الأوردر بالكامل في قاعدة البيانات
     */
    public function createOrder(array $data): Order
    {
        $this->checkStockAvailability($data['items']);

        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'order_number' => $data['order_number'],
                'sales_channel' => $data['sales_channel'],
                'customer_name' => $data['customer_name'] ?? null,
                'customer_email' => $data['customer_email'] ?? null,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($data['items'] as $itemData) {
                $product = Product::where('sku', $itemData['sku'])->first();
                $qty = $itemData['quantity'];
                $priceAtPurchase = $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $priceAtPurchase,
                ]);

                $totalAmount += ($priceAtPurchase * $qty);

                $product->decrement('stock_quantity', $qty);
            }

            $order->update(['total_amount' => $totalAmount]);

            return $order;
        });
    }

   
    private function checkStockAvailability(array $items): void
    {
        foreach ($items as $itemData) {
            $product = Product::where('sku', $itemData['sku'])->first();
            
            if (!$product || $product->stock_quantity < $itemData['quantity']) {
                throw new Exception("Insufficient stock for product SKU: {$itemData['sku']}. Available stock: " . ($product ? $product->stock_quantity : 0), 400);
            }
        }
    }
}