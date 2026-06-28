<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();

        return view('store.checkout', [
            'items' => $items,
            'subtotal' => $items->sum(fn ($item) => $item->quantity * $item->product->price),
            'shippingFee' => $items->isEmpty() ? 0 : 25000,
        ]);
    }

    public function store(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();
        abort_if($items->isEmpty(), 422, 'Cart kosong.');

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:1000'],
        ]);

        $subtotal = $items->sum(fn ($item) => $item->quantity * $item->product->price);
        $shippingFee = 25000;

        $order = DB::transaction(function () use ($request, $items, $data, $subtotal, $shippingFee) {
            $order = Order::create($data + [
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'unit_price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $item->quantity * $item->product->price,
                ]);
            }

            $request->user()->cartItems()->delete();

            return $order;
        });

        return redirect('/orders/'.$order->id)->with('status', 'Order berhasil dibuat.');
    }

    public function orders(Request $request)
    {
        return view('store.orders', [
            'orders' => $request->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return view('store.order', ['order' => $order->load('items')]);
    }
}
