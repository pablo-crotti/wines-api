<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\WinePack;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
            'club_reference' => 'nullable|string',
            'items' => 'required|array',
        ]);

        $order = Order::create($data);

        foreach ($request->items as $item) {
            $pack = WinePack::findOrFail($item['wine_pack_id']);

            OrderItem::create([
                'order_id' => $order->id,
                'wine_pack_id' => $pack->id,
                'quantity' => $item['quantity'],
                'total_price' => $pack->total_price * $item['quantity'],
            ]);
        }

        // TODO: send confirmation email here

        return response()->json([
            'message' => 'Order created, confirmation email sent',
            'order_id' => $order->id
        ], 201);
    }
}
