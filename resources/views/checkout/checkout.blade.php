@extends('layouts.app', ['pageTitle' => 'Checkout'])

@section('body_attrs') data-reload-on-cart @endsection

@php
    $u = $user;
    $fe = fn ($k) => $errors->has($k) ? 'bad' : '';
    $sub = $cart->subtotal();
    $free = money_setting('free_shipping');
    $regCost = $sub >= $free ? 0 : money_setting('shipping_reg');
    $ship = old('ship', 'reg');
@endphp

@section('content')
@if ($cart->isEmpty())
  <section class="band"><div class="wrap">@include('partials.empty-bag')</div></section>
@else
<section class="band pgh"><div class="wrap"><div class="crumb"><a href="{{ route('cart') }}">Bag</a> / Checkout</div><h1>Checkout</h1></div></section>
<section class="band" style="padding-top:10px"><div class="wrap">
<form id="cof" class="cp" method="post" action="{{ route('checkout.store') }}" novalidate data-sub="{{ $sub }}" data-reg="{{ $regCost }}" data-exp="{{ money_setting('shipping_exp') }}">
  @csrf
  <div>
    <div class="stp" style="margin-top:0">Contact</div>
    <div class="fm">
      <label class="w">Email<input class="{{ $fe('email') }}" name="email" type="email" required autocomplete="email" value="{{ old('email', $u?->email) }}">@error('email')<span class="fe">{{ $message }}</span>@enderror</label>
      <label>Phone<input class="{{ $fe('phone') }}" name="phone" type="tel" required autocomplete="tel" placeholder="0812 0000 0000" value="{{ old('phone') }}">@error('phone')<span class="fe">{{ $message }}</span>@enderror</label>
      <label>Full name<input class="{{ $fe('name') }}" name="name" required autocomplete="name" value="{{ old('name', $u?->name) }}">@error('name')<span class="fe">{{ $message }}</span>@enderror</label>
    </div>

    <div class="stp">Shipping address</div>
    <div class="fm">
      <label class="w">Street address<input class="{{ $fe('address') }}" name="address" required autocomplete="street-address" value="{{ old('address') }}">@error('address')<span class="fe">{{ $message }}</span>@enderror</label>
      <label>City<input class="{{ $fe('city') }}" name="city" required autocomplete="address-level2" value="{{ old('city') }}">@error('city')<span class="fe">{{ $message }}</span>@enderror</label>
      <label>Province<select name="province" required>@foreach (config('store.provinces') as $pv)<option @selected(old('province') === $pv)>{{ $pv }}</option>@endforeach</select></label>
      <label>Postal code<input class="{{ $fe('postal_code') }}" name="postal_code" required inputmode="numeric" autocomplete="postal-code" value="{{ old('postal_code') }}">@error('postal_code')<span class="fe">{{ $message }}</span>@enderror</label>
    </div>

    <div class="stp">Delivery</div>
    <div class="opt">
      <label><input type="radio" name="ship" value="reg" @checked($ship === 'reg')><span>Regular<small>3–5 working days</small></span><b>{{ $regCost ? rp($regCost) : 'Free' }}</b></label>
      <label><input type="radio" name="ship" value="exp" @checked($ship === 'exp')><span>Express<small>1–2 working days</small></span><b>{{ rp(money_setting('shipping_exp')) }}</b></label>
    </div>

    <div class="stp">Payment</div>
    <div class="opt">
      @foreach (config('store.payments') as $name => $hint)
        <label><input type="radio" name="pay" value="{{ $name }}" @checked(old('pay', 'Bank transfer') === $name)><span>{{ $name }}<small>{{ $hint }}</small></span></label>
      @endforeach
    </div>
    <p class="note">Concept store: placing an order saves it to your order history. No payment is taken.</p>
  </div>

  <div class="box"><h3>Order summary</h3>
    <div style="max-height:320px;overflow:auto;margin-bottom:14px">
      @foreach ($cart->lines() as $l)
        <div class="ln" style="grid-template-columns:56px 1fr;padding:10px 0"><div class="im">{!! art($l->product, $l->color) !!}</div><div><div class="bt"><h4 style="font-size:14px">{{ $l->product->name }}</h4><span style="font-size:14px">{{ rp($l->total) }}</span></div><div class="m" style="margin:0">{{ color_name($l->color) }} · {{ $l->size }} · ×{{ $l->qty }}</div></div></div>
      @endforeach
    </div>
    @include('partials.summary', ['ship' => $ship === 'exp' ? money_setting('shipping_exp') : $regCost])
    <button class="btn full" style="margin-top:20px">Place order</button>
    @if ($errors->any())<p class="note err" role="alert">Please complete all fields with a valid email.</p>@endif
  </div>
</form>
</div></section>
@endif
@endsection
