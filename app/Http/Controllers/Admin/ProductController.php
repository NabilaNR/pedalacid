<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $products = Product::ordered()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($q).'%'])
                ->orWhereRaw('LOWER(slug) LIKE ?', ['%'.mb_strtolower($q).'%'])))
            ->when($request->query('category'), fn ($b, $c) => $b->where('category', $c))
            ->paginate(20)->withQueryString();

        return view('admin.products.index', compact('products', 'q'));
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product([
            'colors' => ['black'], 'sizes' => config('store.sizes'), 'gender' => 'unisex',
            'collection' => 'core', 'type' => 'jersey', 'position' => (int) Product::max('position') + 1,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::create($this->validated($request));

        return redirect()->route('admin.products.edit', $product)->with('ok', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('admin.products.edit', $product)->with('ok', 'Product saved.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('ok', "“{$product->name}” deleted. Past orders keep its name and price.");
    }

    protected function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('products')->ignore($product?->id)],
            'category' => ['required', Rule::in(config('store.categories'))],
            'gender' => ['required', Rule::in(array_keys(config('store.genders')))],
            'collection' => ['required', Rule::in(array_keys(config('store.collections')))],
            'type' => ['required', Rule::in(array_keys(config('store.types')))],
            'price' => 'required|integer|min:0|max:1000000000',
            'colors' => 'required|array|min:1',
            'colors.*' => [Rule::in(array_keys(config('store.colors')))],
            'sizes' => 'required|array|min:1',
            'sizes.*' => [Rule::in(config('store.all_sizes'))],
            'description' => 'required|string|max:5000',
            'material' => 'required|string|max:255',
            'position' => 'nullable|integer|min:0|max:65000',
        ], ['slug.regex' => 'Use lowercase letters, numbers and dashes only.']);

        // Keep sizes and colours in their canonical order.
        $data['sizes'] = array_values(array_intersect(config('store.all_sizes'), $data['sizes']));
        $data['colors'] = array_values(array_intersect(array_keys(config('store.colors')), $data['colors']));
        $data['is_new'] = $request->boolean('is_new');
        $data['is_bestseller'] = $request->boolean('is_bestseller');
        $data['position'] = (int) ($data['position'] ?? 0);

        return $data;
    }
}
