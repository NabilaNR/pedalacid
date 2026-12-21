@extends('admin.layout', ['title' => 'Orders'])

@section('content')
<div class="top"><div><h1>Orders</h1><p>{{ $counts->sum() }} orders in total.</p></div></div>

<div class="tabs">
  <a href="{{ route('admin.orders.index', array_filter(['q' => $q])) }}" class="{{ $status ? '' : 'on' }}">All<small>{{ $counts->sum() }}</small></a>
  @foreach (\App\Models\Order::STATUSES as $st)<a href="{{ route('admin.orders.index', array_filter(['status' => $st, 'q' => $q])) }}" class="{{ $status === $st ? 'on' : '' }}">{{ $st }}<small>{{ $counts[$st] ?? 0 }}</small></a>@endforeach
</div>
<form class="filters" method="get">
  @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
  <input type="search" name="q" value="{{ $q }}" placeholder="Order number, name or email…" aria-label="Search orders">
  <button class="btn ghost">Search</button>@if ($q)<a class="link" href="{{ route('admin.orders.index', array_filter(['status' => $status])) }}">Clear</a>@endif
</form>

<div class="tw"><table class="t"><thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Delivery</th><th>Payment</th><th>Status</th><th class="num">Total</th></tr></thead><tbody>
@forelse ($orders as $o)
  <tr>
    <td><a class="rowlink" href="{{ route('admin.orders.show', $o) }}">{{ $o->number }}</a><br><span class="muted">{{ $o->items_count }} {{ Str::plural('line', $o->items_count) }}</span></td>
    <td>{{ $o->created_at->format('j M Y') }}<br><span class="muted">{{ $o->created_at->format('H:i') }}</span></td>
    <td>{{ $o->name }}<br><span class="muted">{{ $o->email }}</span></td>
    <td>{{ $o->shipping_method === 'exp' ? 'Express' : 'Regular' }}<br><span class="muted">{{ $o->city }}</span></td>
    <td>{{ $o->payment_method }}</td>
    <td>@include('admin.partials.status', ['status' => $o->status])</td>
    <td class="num"><b>{{ rp($o->total) }}</b></td>
  </tr>
@empty
  <tr><td colspan="7" class="empty">No orders found.</td></tr>
@endforelse
</tbody></table></div>
{{ $orders->links('admin.partials.pagination') }}
@endsection
