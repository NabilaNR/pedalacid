<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $results = collect();
        if ($q !== '') {
            $needle = Str::lower($q);
            $results = Product::ordered()->get()->filter(fn (Product $p) => Str::contains(
                Str::lower(implode(' ', [$p->name, $p->category, $p->description, $p->material, $p->collectionName()])),
                $needle
            ))->values();
        }

        if ($request->ajax()) {
            return view('partials.search-results', compact('q', 'results'));
        }

        return view('shop.search', compact('q', 'results'));
    }
}
