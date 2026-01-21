<?php

namespace App\Actions\Orders;

use App\Models\User;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CancelOrderAction
{
    public function execute(Order $order, User $user): Order
    {
        if($user->tenant_id!==$order->tenant_id) abort(403,'Unauthorized');
        if($order->status==='cancelled') abort(400,'Already cancelled');

        return DB::transaction(function() use ($order){
            foreach($order->items as $item){
                $product = $item->product()->lockForUpdate()->first();
                $product->increment('stock_quantity',$item->quantity);
            }
            $order->status='cancelled';
            $order->save();
            return $order->load('items.product');
        });
    }
}