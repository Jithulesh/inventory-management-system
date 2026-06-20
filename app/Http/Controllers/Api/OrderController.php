<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(
            Order::orderBy('id', 'desc')->get()
        );
    }

    public function store(Request $request)
    {
        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'message' => 'Insufficient stock'
            ], 422);
        }

        $order = Order::create([
            'order_number' => 'ORD-' . time(),
            'total_amount_cents' => $product->price_cents * $request->quantity,
            'status' => 'completed'
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price_at_purchase_cents' => $product->price_cents
        ]);

        $product->stock_quantity =
            $product->stock_quantity - $request->quantity;

        $product->save();

        return response()->json([
            'message' => 'Order placed successfully',
            'order_id' => $order->id
        ]);
    }
}