@extends('layouts.app', ['pageTitle' => 'Account'])

@if ($tab === 'wish')
  @section('body_attrs') data-reload-on-wish @endsection
@endif

@section('content')
<section class="band pgh"><div class="wrap"><h1>Hello, {{ $user->firstName() }}.</h1></div></section>
<section class="band" style="padding-top:20px"><div class="wrap">
  <div class="stat">
    <div><b>{{ $orders->count() }}</b><span>Orders</span></div>
    <div><b>{{ $wish->count() }}</b><span>Saved items</span></div>
    <div><b>{{ number_format($orders->sum('total'), 0, ',', '.') }}</b><span>Total spent (Rp)</span></div>
  </div>
  <div class="acc">
    <nav class="acn">
      <a href="{{ route('account', ['tab' => 'orders']) }}" class="{{ $tab === 'orders' ? 'on' : '' }}">Order history</a>
      <a href="{{ route('account', ['tab' => 'wish']) }}" class="{{ $tab === 'wish' ? 'on' : '' }}">Wishlist</a>
      <a href="{{ route('account', ['tab' => 'profile']) }}" class="{{ $tab === 'profile' ? 'on' : '' }}">Profile</a>
      <form method="post" action="{{ route('logout') }}">@csrf<button>Sign out</button></form>
    </nav>
    <div>
      @if ($tab === 'orders')
        @forelse ($orders as $order)
          <div class="ord">@include('partials.order-box')</div>
        @empty
          <div class="empty">No orders yet.<br><a class="btn" href="{{ route('shop') }}" style="margin-top:14px">Start shopping</a></div>
        @endforelse
      @elseif ($tab === 'wish')
        @if ($wishProducts->isNotEmpty())
          <div class="grid">@foreach ($wishProducts as $p)@include('partials.card')@endforeach</div>
        @else
          <div class="empty">Nothing saved yet. Tap the heart on any product.</div>
        @endif
      @else
        <form method="post" action="{{ route('account.update') }}" class="fm">
          @csrf @method('PUT')
          <label>Full name<input name="name" value="{{ old('name', $user->name) }}" autocomplete="name">@error('name')<span class="fe">{{ $message }}</span>@enderror</label>
          <label>Email<input name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email">@error('email')<span class="fe">{{ $message }}</span>@enderror</label>
          <label class="w">Default size<select name="default_size">@foreach (config('store.sizes') as $s)<option @selected($user->default_size === $s)>{{ $s }}</option>@endforeach</select></label>
          <div><button class="btn">Save details</button></div>
        </form>
      @endif
    </div>
  </div>
</div></section>
@endsection
