<?php

namespace App\Actions\Orders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateOrderAction
{
    public function execute(array $data, User $user): Order
    {
        return DB::transaction(function () use ($data, $user) {

            $order = Order::create([
                'tenant_id' => app(Tenant::class)->id,
                'user_id' => $user->id,
                'status' => 'pending',
                'total_amount' => 0
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    abort(400, 'Insufficient stock');
                }
                $product->decrement('stock_quantity', $item['quantity']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);

                $total += $product->price * $item['quantity'];
            }

            $order->update(['total_amount' => $total]);

            return $order->load('items.product');
        });
    }
}