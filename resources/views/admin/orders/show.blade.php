@extends('admin.layout', ['title' => 'Order '.$order->number])

@section('content')
<div class="crumb"><a href="{{ route('admin.orders.index') }}">Orders</a> / {{ $order->number }}</div>
<div class="top"><div><h1>Order {{ $order->number }}</h1><p>Placed {{ $order->created_at->format('j F Y, H:i') }} · @include('admin.partials.status', ['status' => $order->status])</p></div></div>

<div class="cols2">
  <div>
    <div class="tw"><table class="t"><thead><tr><th style="width:60px"></th><th>Item</th><th>Variant</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Total</th></tr></thead><tbody>
      @foreach ($order->items as $it)
        <tr>
          <td>@if ($it->product)<span class="thumb" style="display:block">{!! art($it->product, $it->color) !!}</span>@endif</td>
          <td>@if ($it->product)<a class="rowlink" href="{{ route('admin.products.edit', $it->product) }}">{{ $it->product_name }}</a>@else{{ $it->product_name }} <span class="muted">(deleted)</span>@endif</td>
          <td>{{ color_name($it->color) }} · {{ $it->size }}</td>
          <td class="num">{{ $it->quantity }}</td>
          <td class="num">{{ rp($it->unit_price) }}</td>
          <td class="num">{{ rp($it->unit_price * $it->quantity) }}</td>
        </tr>
      @endforeach
      <tr><td colspan="5" class="num muted">Subtotal</td><td class="num">{{ rp($order->subtotal) }}</td></tr>
      <tr><td colspan="5" class="num muted">Shipping ({{ $order->shipping_method === 'exp' ? 'Express' : 'Regular' }})</td><td class="num">{{ $order->shipping_cost ? rp($order->shipping_cost) : 'Free' }}</td></tr>
      <tr><td colspan="5" class="num"><b>Total</b></td><td class="num"><b>{{ rp($order->total) }}</b></td></tr>
    </tbody></table></div>
  </div>

  <div style="display:grid;gap:16px">
    <div class="card"><h2>Status</h2>
      <form method="post" action="{{ route('admin.orders.update', $order) }}" class="actions">
        @csrf @method('PATCH')
        <select name="status" aria-label="Order status" style="min-height:40px;border:1px solid var(--line);border-radius:6px;padding:0 10px;flex:1">@foreach (\App\Models\Order::STATUSES as $st)<option @selected($order->status === $st)>{{ $st }}</option>@endforeach</select>
        <button class="btn">Update</button>
      </form>
      <p class="muted" style="font-size:12.5px;margin:10px 0 0">The customer sees this status in their order history.</p>
    </div>
    <div class="card"><h2>Customer</h2>
      <dl class="dl">
        <dt>Name</dt><dd>{{ $order->name }}</dd>
        <dt>Email</dt><dd><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></dd>
        <dt>Phone</dt><dd>{{ $order->phone }}</dd>
        <dt>Account</dt><dd>@if ($order->user)<a href="{{ route('admin.customers.show', $order->user) }}">{{ $order->user->name }}</a>@else<span class="muted">Guest checkout</span>@endif</dd>
      </dl>
    </div>
    <div class="card"><h2>Delivery</h2>
      <dl class="dl">
        <dt>Address</dt><dd>{{ $order->address }}<br>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</dd>
        <dt>Method</dt><dd>{{ $order->shipping_method === 'exp' ? 'Express (1–2 days)' : 'Regular (3–5 days)' }}</dd>
        <dt>Payment</dt><dd>{{ $order->payment_method }}</dd>
      </dl>
    </div>
  </div>
</div>
@endsection
