@extends('layouts.app', ['pageTitle' => 'Order '.$order->number])

@section('content')
<section class="band"><div class="wrap ok">
  <div class="ck">✓</div>
  <h1>Thank you, {{ explode(' ', trim($order->name))[0] }}.</h1>
  <p style="font-size:17px;color:#3d3d38;margin:16px 0 28px">Order <b>{{ $order->number }}</b> is confirmed. We'll send updates to {{ $order->email }} as it ships to {{ $order->city }}.</p>
  <div class="box" style="position:static;text-align:left">@include('partials.order-box')</div>
  <div style="display:flex;gap:8px;justify-content:center;margin-top:24px;flex-wrap:wrap">
    <a class="btn" href="{{ route('account') }}">{{ auth()->check() ? 'View order history' : 'Sign in to save this order' }}</a>
    <a class="btn ghost" href="{{ route('shop') }}">Keep shopping</a>
  </div>
</div></section>
@endsection
