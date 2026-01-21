<?php

namespace App\Actions\Orders;

use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MarkOrderAsPaidAction
{
    public function execute(Order $order): Order
    {
        return DB::transaction(function () use ($order) {

            // Ensure order belongs to current tenant
            if ($order->tenant_id !== app(Tenant::class)->id) {
                abort(403, 'Unauthorized order access');
            }

            // Prevent double payment
            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Only pending orders can be paid'
                ]);
            }

            // Mark as paid
            $order->update([
                'status' => 'paid'
            ]);

            return $order->fresh();
        });
    }
}
