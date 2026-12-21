@extends('admin.layout', ['title' => 'Customers'])

@section('content')
<div class="top"><div><h1>Customers</h1><p>{{ $customers->total() }} accounts.</p></div></div>
<form class="filters" method="get"><input type="search" name="q" value="{{ $q }}" placeholder="Name or email…" aria-label="Search customers"><button class="btn ghost">Search</button>@if ($q)<a class="link" href="{{ route('admin.customers.index') }}">Clear</a>@endif</form>

<div class="tw"><table class="t"><thead><tr><th>Customer</th><th>Joined</th><th>Default size</th><th class="num">Orders</th><th class="num">Spent</th></tr></thead><tbody>
@forelse ($customers as $c)
  <tr>
    <td><a class="rowlink" href="{{ route('admin.customers.show', $c) }}">{{ $c->name }}</a> @if ($c->is_admin)<span class="bdg new">Admin</span>@endif<br><span class="muted">{{ $c->email }}</span></td>
    <td>{{ $c->created_at->format('j M Y') }}</td>
    <td>{{ $c->default_size }}</td>
    <td class="num">{{ $c->orders_count }}</td>
    <td class="num">{{ rp($c->spent ?? 0) }}</td>
  </tr>
@empty
  <tr><td colspan="5" class="empty">No customers yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $customers->links('admin.partials.pagination') }}
@endsection
