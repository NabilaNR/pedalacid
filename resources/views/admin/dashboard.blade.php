@extends('admin.layout', ['title' => 'Dashboard'])

@section('content')
<div class="top"><div><h1>Dashboard</h1><p>{{ now()->format('l, j F Y') }}</p></div><div class="actions"><a class="btn ghost" href="{{ route('admin.products.create') }}">+ New product</a><a class="btn" href="{{ route('admin.orders.index', ['status' => 'Processing']) }}">Orders to process ({{ $openOrders }})</a></div></div>

<div class="stats">
  <div class="stat hl"><b>{{ rp($revenue) }}</b><span>Total sales (excl. cancelled)</span></div>
  <div class="stat"><b>{{ rp($revenue30) }}</b><span>Sales, last 30 days</span></div>
  <div class="stat"><b>{{ $orderCount }}</b><span>Orders · {{ $openOrders }} processing</span></div>
  <div class="stat"><b>{{ $customers }}</b><span>Customer accounts</span></div>
  <div class="stat"><b>{{ $subscribers }}</b><span>Newsletter subscribers</span></div>
</div>

<div class="cols2">
  <div class="card" style="padding:0">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:18px 20px 6px"><h2 style="margin:0">Recent orders</h2><a href="{{ route('admin.orders.index') }}" class="link">All orders</a></div>
    @if ($recent->isEmpty())
      <div class="empty">No orders yet.</div>
    @else
      <div style="overflow-x:auto"><table class="t" style="min-width:520px"><thead><tr><th>Order</th><th>Customer</th><th>Status</th><th class="num">Total</th></tr></thead><tbody>
        @foreach ($recent as $o)
          <tr><td><a class="rowlink" href="{{ route('admin.orders.show', $o) }}">{{ $o->number }}</a><br><span class="muted">{{ $o->created_at->format('j M, H:i') }}</span></td><td>{{ $o->name }}<br><span class="muted">{{ $o->city }}</span></td><td>@include('admin.partials.status', ['status' => $o->status])</td><td class="num">{{ rp($o->total) }}</td></tr>
        @endforeach
      </tbody></table></div>
    @endif
  </div>
  <div class="card">
    <h2>Best sellers</h2>
    @forelse ($topProducts as $i => $t)
      <div style="display:grid;grid-template-columns:22px 1fr auto;gap:10px;padding:9px 0;border-bottom:1px solid var(--line)"><span class="mono muted">{{ $i + 1 }}</span><span>{{ $t->product_name }}<br><span class="muted">{{ rp($t->sales) }}</span></span><b>{{ $t->qty }} sold</b></div>
    @empty
      <p class="muted" style="margin:0">Sales will show here once orders come in.</p>
    @endforelse
  </div>
</div>
@endsection
