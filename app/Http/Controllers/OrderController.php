<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Resources\OrderResource;
use App\Http\Requests\StoreOrderRequest;
use App\Actions\Orders\CancelOrderAction;
use App\Actions\Orders\CreateOrderAction;
use App\Actions\Orders\MarkOrderAsPaidAction;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, CreateOrderAction $create)
    {
        $order = $create->execute($request->validated(), auth()->user());
        return new OrderResource($order);
    }

    public function cancel($id, CancelOrderAction $cancel)
    {
        $order = Order::with('items.product')->findOrFail($id);
        $order = $cancel->execute($order, auth()->user());
        return response()->json(['status' => 'success', 'message' => 'Order cancelled', 'data' => new OrderResource($order)]);
    }

    public function markAsPaid($id, MarkOrderAsPaidAction $markAsPaid)
    {
        $order = Order::findOrFail($id);

        $paidOrder = $markAsPaid->execute($order);

        return response()->json([
            'status' => 'success',
            'data' => $paidOrder
        ]);
    }
}