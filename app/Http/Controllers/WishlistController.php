<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Wishlist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Wishlist $wish): View
    {
        return view('shop.wishlist', ['products' => $wish->products()]);
    }

    public function toggle(Request $request, Product $product, Wishlist $wish)
    {
        $saved = $wish->toggle($product);

        return $this->respond(
            $request,
            $saved ? 'Saved to wishlist' : 'Removed from wishlist',
            $saved ? ['View', route('wishlist')] : null,
            ['saved' => $saved, 'slug' => $product->slug],
        );
    }
}
