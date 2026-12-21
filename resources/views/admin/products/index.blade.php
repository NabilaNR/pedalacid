@extends('admin.layout', ['title' => 'Products'])

@section('content')
<div class="top"><div><h1>Products</h1><p>{{ $products->total() }} products in the catalogue.</p></div><a class="btn" href="{{ route('admin.products.create') }}">+ New product</a></div>

<form class="filters" method="get">
  <input type="search" name="q" value="{{ $q }}" placeholder="Search name or code…" aria-label="Search products">
  <select name="category" aria-label="Category" onchange="this.form.submit()"><option value="">All categories</option>@foreach (config('store.categories') as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
  <button class="btn ghost">Search</button>
  @if ($q || request('category'))<a class="link" href="{{ route('admin.products.index') }}">Clear</a>@endif
</form>

<div class="tw"><table class="t"><thead><tr><th style="width:60px"></th><th>Product</th><th>Category</th><th>Colours</th><th>Labels</th><th class="num">Price</th><th class="num">Order</th></tr></thead><tbody>
@forelse ($products as $p)
  <tr>
    <td><a class="thumb" href="{{ route('admin.products.edit', $p) }}" style="display:block">{!! art($p) !!}</a></td>
    <td><a class="rowlink" href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a><br><span class="mono muted">{{ $p->slug }} · {{ config('store.genders.'.$p->gender) }} · {{ $p->collectionName() }}</span></td>
    <td>{{ $p->category }}</td>
    <td>@foreach ($p->colors as $k)<i class="dot" style="background:{{ config("store.colors.$k.h") }}" title="{{ color_name($k) }}"></i> @endforeach</td>
    <td>@if ($p->is_new)<span class="bdg new">New</span> @endif @if ($p->is_bestseller)<span class="bdg">Best seller</span>@endif</td>
    <td class="num">{{ rp($p->price) }}</td>
    <td class="num muted">{{ $p->position }}</td>
  </tr>
@empty
  <tr><td colspan="7" class="empty">No products found.</td></tr>
@endforelse
</tbody></table></div>
{{ $products->links('admin.partials.pagination') }}
@endsection
