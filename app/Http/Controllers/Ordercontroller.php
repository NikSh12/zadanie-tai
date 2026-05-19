<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if(empty($cart)) {
            return back();
        }

        // TOTAL
        $total = 0;

        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // DISCOUNT
        $discount = DB::table('discount_codes')
            ->where('code', $request->discount_code)
            ->where('is_active', 1)
            ->first();

        if($discount) {

            if($discount->discount_type == 'percent') {
                $total -= ($total * $discount->discount_value / 100);
            }

            if($discount->discount_type == 'amount') {
                $total -= $discount->discount_value;
            }
        }

        if($total < 0) $total = 0;

        // CREATE ORDER
        $order = Order::create([
            'name' => $request->name,
            'email' => $request->email,
            'total_price' => $total,
            'discount_code' => $request->discount_code
        ]);

        // ORDER ITEMS
        foreach($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        // CLEAR CART
        session()->forget('cart');

        return redirect('/')->with('success', 'Order completed!');
    }
}