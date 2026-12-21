<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request, [], 'Shop all', 'The full PEDALACID range: performance kit and off-bike pieces.');
    }

    public function men(Request $request): View
    {
        return $this->listing($request, ['g' => 'men'], 'Men', 'Race-fit jerseys, bibs and layers patterned for men, plus our unisex essentials.');
    }

    public function women(Request $request): View
    {
        return $this->listing($request, ['g' => 'women'], 'Women', 'Women-specific cuts, chamois and fits, plus our unisex essentials.');
    }

    public function accessories(Request $request): View
    {
        return $this->listing($request, ['cat' => 'Cycling Accessories'], 'Accessories', 'Caps, socks, bottles and bags. The small details that finish the kit.');
    }

    public function collection(Request $request, string $key): View
    {
        $c = config("store.collections.$key") ?? abort(404);

        return $this->listing($request, ['col' => $key], $c['n'], $c['d'], 'Collections');
    }

    public function condition(Request $request, string $key): View
    {
        $c = config("store.conditions.$key") ?? abort(404);

        return $this->listing($request, ['cond' => $key], $c['n'].' riding', $c['d'], 'Conditions');
    }

    public function category(string $slug): RedirectResponse
    {
        $c = config("store.category_slugs.$slug") ?? abort(404);

        return redirect()->route('shop', ['cat' => [$c[0]]]);
    }

    public function collections(): View
    {
        $products = Product::ordered()->get();

        return view('shop.collections', [
            'collections' => collect(config('store.collections'))->map(fn ($c, $k) => (object) [
                ...$c, 'key' => $k, 'items' => $products->where('collection', $k)->values(),
            ]),
        ]);
    }

    protected function listing(Request $request, array $base, string $title, string $sub, string $crumb = 'Shop'): View
    {
        $pool = $this->applyBase(Product::ordered()->get(), $base);

        $f = [
            'cat' => array_values(array_intersect((array) $request->query('cat', []), config('store.categories'))),
            'size' => array_map('strval', (array) $request->query('size', [])),
            'color' => array_map('strval', (array) $request->query('color', [])),
            'sort' => in_array($request->query('sort'), ['feat', 'new', 'lo', 'hi', 'az'], true) ? $request->query('sort') : 'feat',
        ];

        $list = $pool
            ->when($f['cat'], fn ($c) => $c->filter(fn ($p) => in_array($p->category, $f['cat'], true)))
            ->when($f['size'], fn ($c) => $c->filter(fn ($p) => array_intersect($p->sizes, $f['size'])))
            ->when($f['color'], fn ($c) => $c->filter(fn ($p) => array_intersect($p->colors, $f['color'])));

        $list = match ($f['sort']) {
            'lo' => $list->sortBy('price'),
            'hi' => $list->sortByDesc('price'),
            'az' => $list->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
            'new' => $list->sortByDesc(fn ($p) => (int) $p->is_new),
            default => $list->sortByDesc(fn ($p) => (int) $p->is_bestseller + (int) $p->is_new),
        };

        return view('shop.index', [
            'title' => $title,
            'sub' => $sub,
            'crumb' => $crumb,
            'base' => $base,
            'pool' => $pool,
            'products' => $list->values(),
            'f' => $f,
            'cats' => array_values(array_filter(config('store.categories'), fn ($c) => $pool->contains('category', $c))),
            'sizes' => $pool->pluck('sizes')->flatten()->unique()->values(),
            'colors' => array_values(array_filter(array_keys(config('store.colors')), fn ($k) => $pool->contains(fn ($p) => in_array($k, $p->colors, true)))),
        ]);
    }

    protected function applyBase(Collection $products, array $base): Collection
    {
        return $products->filter(function (Product $p) use ($base) {
            return (empty($base['cond']) || in_array($p->slug, config("store.conditions.{$base['cond']}.ids"), true))
                && (empty($base['g']) || $p->gender === $base['g'] || $p->gender === 'unisex')
                && (empty($base['cat']) || $p->category === $base['cat'])
                && (empty($base['col']) || $p->collection === $base['col']);
        })->values();
    }
}
