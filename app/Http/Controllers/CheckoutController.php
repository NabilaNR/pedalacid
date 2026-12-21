<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View
    {
        return view('checkout.checkout', ['user' => auth()->user()]);
    }

    public function store(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart');
        }

        $data = $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'province' => ['required', Rule::in(config('store.provinces'))],
            'postal_code' => 'required|string|max:12',
            'ship' => ['required', Rule::in(['reg', 'exp'])],
            'pay' => ['required', Rule::in(array_keys(config('store.payments')))],
        ], [], ['postal_code' => 'postal code']);

        $ship = $cart->shipping($data['ship']);
        $subtotal = $cart->subtotal();

        $order = DB::transaction(function () use ($data, $cart, $ship, $subtotal) {
            do {
                $number = 'PA'.substr((string) (int) (microtime(true) * 1000), -7);
            } while (Order::where('number', $number)->exists());

            $order = Order::create([
                'number' => $number,
                'user_id' => auth()->id(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'postal_code' => $data['postal_code'],
                'shipping_method' => $data['ship'],
                'shipping_cost' => $ship,
                'payment_method' => $data['pay'],
                'subtotal' => $subtotal,
                'total' => $subtotal + $ship,
            ]);

            foreach ($cart->lines() as $l) {
                $order->items()->create([
                    'product_id' => $l->product->id,
                    'product_name' => $l->product->name,
                    'color' => $l->color,
                    'size' => $l->size,
                    'quantity' => $l->qty,
                    'unit_price' => $l->product->price,
                ]);
            }

            return $order;
        });

        $cart->clear();
        if (! auth()->check()) {
            $request->session()->push('guest_orders', $order->number);
        }

        return redirect()->route('order', $order);
    }

    public function confirmation(Request $request, Order $order): View
    {
        $mine = auth()->check()
            ? $order->user_id === auth()->id() || in_array($order->number, $request->session()->get('guest_orders', []), true)
            : in_array($order->number, $request->session()->get('guest_orders', []), true);
        abort_unless($mine, 404);

        return view('checkout.confirmation', ['order' => $order->load('items.product')]);
    }
}
