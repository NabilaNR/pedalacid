<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('checkout.cart');
    }

    public function store(Request $request, Cart $cart)
    {
        $product = Product::where('slug', $request->input('product'))->firstOrFail();

        $data = $request->validate([
            'color' => ['nullable', Rule::in($product->colors)],
            'size' => ['required', Rule::in($product->sizes), function ($attr, $value, $fail) use ($product) {
                if ($product->isSoldOut($value)) {
                    $fail("Size $value is sold out.");
                }
            }],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:9'],
        ], ['size.required' => 'Please choose a size.']);

        $cart->add($product, $data['color'] ?? $product->colors[0], $data['size'], (int) ($data['quantity'] ?? 1));

        return $this->respond($request, "Added {$product->name} ({$data['size']})", ['View bag', route('cart')], ['open_bag' => true]);
    }

    public function update(Request $request, Cart $cart)
    {
        $data = $request->validate(['key' => 'required|string', 'delta' => 'required|integer|in:-1,1']);
        $cart->change($data['key'], (int) $data['delta']);

        return $this->respond($request, 'Bag updated');
    }

    public function destroy(Request $request, Cart $cart)
    {
        $slug = $cart->remove((string) $request->input('key'));
        $name = $slug ? Product::where('slug', $slug)->value('name') : null;

        return $this->respond($request, $name ? "Removed $name" : 'Removed');
    }
}
