<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        // Simple matching by name for now
        $orders = Order::where('customer_name', auth()->user()->name)
                      ->latest()
                      ->get();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        // 1. Config Midtrans
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('services.midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('services.midtrans.is_3ds');

        // 2. Create Order
        $order = Order::create([
            'code' => 'ORD-' . strtoupper(Str::random(8)),
            'customer_name' => $request->name,
            'customer_email' => auth()->user()->email, // Use auth email
            'customer_address' => $request->address,
            'total' => 0,
            'status' => 'pending'
        ]);

        $total = 0;
        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['id']);
            $sub = $product->price * $item['qty'];
            $total += $sub;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['qty'],
                'price' => $product->price
            ]);
        }

        $order->update(['total' => $total]);

        // 3. Generate Snap Token
        $params = [
            'transaction_details' => [
                'order_id' => $order->code, // Use Code not ID for external ref
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'email' => auth()->user()->email,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            return response()->json([
                'order_id' => $order->id,
                'snap_token' => $snapToken
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }
}
