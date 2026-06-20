<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function summary()
{
    $topProduct = OrderItem::select(
            'products.name',
            DB::raw('SUM(order_items.quantity) as total_sold')
        )
        ->join('products', 'products.id', '=', 'order_items.product_id')
        ->groupBy('products.id', 'products.name')
        ->orderByDesc('total_sold')
        ->first();

    return response()->json([
        'total_products' => Product::count(),
        'total_orders' => Order::count(),
        'total_revenue_cents' => Order::sum('total_amount_cents'),
        'low_stock_items' => Product::where('stock_quantity', '<', 5)->count(),
        'top_selling_product' =>
            $topProduct ? $topProduct->name : 'No Orders'
    ]);
}

    public function orderSummary()
    {
        $topProduct = OrderItem::select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_sold')
            )
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->first();

        return response()->json([
            'total_orders' => Order::count(),
            'total_sales_volume' => Order::sum('total_amount_cents'),
            'top_selling_product' => $topProduct ? $topProduct->name : 'No Orders'
        ]);
    }
}