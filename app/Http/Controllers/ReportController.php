<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Daily Sales Summary
     * Returns total sales per day for the last 30 days
     */
    public function dailySales(Request $request)
    {
        $tenantId = app(Tenant::class)->id;

        $sales = Order::where('tenant_id', $tenantId)
            ->where('status', 'paid')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total_sales')
            )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $sales
        ]);
    }

    /**
     * Top 5 Selling Products
     */
    public function topProducts(Request $request)
    {
        $tenantId = app(Tenant::class)->id;
        $start = $request->query('start', Carbon::now()->subMonth()->toDateString());
        $end = $request->query('end', Carbon::now()->toDateString());

        $topProducts = OrderItem::whereHas('order', function ($q) use ($tenantId, $start, $end) {
            $q->where('tenant_id', $tenantId)
                ->where('status', 'paid')
                ->whereBetween('created_at', [$start, $end]);
        })
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $topProducts
        ]);
    }

    /**
     * Low Stock Report
     */
    public function lowStock()
    {
        $tenantId = app(Tenant::class)->id;

        $products = Product::where('tenant_id', $tenantId)
            ->whereColumn('stock_quantity', '<', 'low_stock_threshold')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }

    public function index()
    {
        $tenant = app(Tenant::class);  // Should return Tenant model
        return response()->json($tenant);
    }
}