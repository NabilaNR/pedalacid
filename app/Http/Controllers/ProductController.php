<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Request $request, Product $product): View
    {
        $related = Product::ordered()
            ->where('id', '!=', $product->id)
            ->where(fn ($q) => $q->where('category', $product->category)->orWhere('collection', $product->collection))
            ->take(4)->get();

        return view('shop.product', [
            'p' => $product,
            'color' => $this->color($request, $product),
            'related' => $related,
        ]);
    }

    /** Quick view contents for the modal. */
    public function quick(Request $request, Product $product): View
    {
        return view('partials.quick-view', [
            'p' => $product,
            'color' => $this->color($request, $product),
            'pick' => $request->boolean('pick'),
        ]);
    }

    /** Gallery markup for another colour (product page and quick view). */
    public function gallery(Request $request, Product $product): Response
    {
        $color = $this->color($request, $product);
        if ($request->boolean('single')) {
            return response(art($product, $color, 'front'));
        }

        return response(view('partials.gallery', ['p' => $product, 'color' => $color])->render());
    }

    protected function color(Request $request, Product $product): string
    {
        $c = $request->query('color');

        return in_array($c, $product->colors, true) ? $c : $product->colors[0];
    }
}
