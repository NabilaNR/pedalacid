@extends('layouts.app', ['pageTitle' => 'Your bag'])

@section('body_attrs') data-reload-on-cart @endsection

@section('content')
<section class="band pgh"><div class="wrap"><h1>Your bag</h1></div></section>
<section class="band" style="padding-top:20px"><div class="wrap">
  @if ($cart->isEmpty())
    @include('partials.empty-bag')
  @else
    <div class="cp">
      <div>@include('partials.cart-lines')</div>
      <div class="box"><h3>Order summary</h3>@include('partials.summary', ['ship' => 0])
        <a class="btn full" href="{{ route('checkout') }}" style="margin-top:20px">Checkout</a>
        <a href="{{ route('shop') }}" style="display:block;text-align:center;margin-top:14px;font-size:14px">Continue shopping</a>
      </div>
    </div>
  @endif
</div></section>
@endsection
