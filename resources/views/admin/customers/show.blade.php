@extends('admin.layout', ['title' => $customer->name])

@section('content')
<div class="crumb"><a href="{{ route('admin.customers.index') }}">Customers</a> / {{ $customer->name }}</div>
<div class="top"><div><h1>{{ $customer->name }}</h1><p>{{ $customer->email }} · joined {{ $customer->created_at->format('j M Y') }}</p></div></div>

<div class="stats">
  <div class="stat"><b>{{ $orders->count() }}</b><span>Orders</span></div>
  <div class="stat"><b>{{ rp($orders->where('status', '!=', 'Cancelled')->sum('total')) }}</b><span>Spent</span></div>
  <div class="stat"><b>{{ $wishlist->count() }}</b><span>Wishlist items</span></div>
  <div class="stat"><b>{{ $customer->default_size }}</b><span>Default size</span></div>
</div>

<div class="cols2">
  <div class="tw"><table class="t" style="min-width:480px"><thead><tr><th>Order</th><th>Date</th><th>Status</th><th class="num">Total</th></tr></thead><tbody>
    @forelse ($orders as $o)
      <tr><td><a class="rowlink" href="{{ route('admin.orders.show', $o) }}">{{ $o->number }}</a></td><td>{{ $o->created_at->format('j M Y') }}</td><td>@include('admin.partials.status', ['status' => $o->status])</td><td class="num">{{ rp($o->total) }}</td></tr>
    @empty
      <tr><td colspan="4" class="empty">No orders yet.</td></tr>
    @endforelse
  </tbody></table></div>
  <div class="card"><h2>Wishlist</h2>
    @forelse ($wishlist as $p)
      <div style="display:grid;grid-template-columns:44px 1fr;gap:10px;align-items:center;padding:6px 0"><span class="thumb" style="width:44px;aspect-ratio:4/5;background:var(--o);border-radius:4px;overflow:hidden">{!! art($p) !!}</span><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a></div>
    @empty
      <p class="muted" style="margin:0">Nothing saved.</p>
    @endforelse
  </div>
</div>
@endsection
