<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use App\Models\Ride;
use App\Support\Rides;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Rides $rides): View
    {
        $products = Product::ordered()->get()->keyBy('slug');

        $categories = collect(config('store.category_slugs'))->map(function ($c, $slug) use ($products) {
            $inCat = $products->where('category', $c[0]);

            return (object) [
                'slug' => $slug,
                'label' => $c[1],
                'count' => $inCat->count(),
                'preview' => $inCat->firstWhere('is_bestseller', true) ?? $inCat->first(),
            ];
        });

        $looks = collect(config('store.looks'))->map(fn ($l) => (object) [
            't' => $l['t'], 's' => $l['s'],
            'products' => collect($l['ids'])->map(fn ($id) => $products[$id] ?? null)->filter(),
        ]);

        $upcoming = Ride::upcoming()->take(2)->get();

        return view('home', [
            'products' => $products,
            'newArrivals' => $products->where('is_new', true)->values(),
            'bestSellers' => $products->where('is_bestseller', true)->take(8)->values(),
            'categories' => $categories,
            'looks' => $looks,
            'rides' => $upcoming,
            'nextRide' => $upcoming->first(),
            'joined' => $rides->joined(),
            'journal' => Article::published()->take(4)->get(),
        ]);
    }
}
