@extends('layouts.app', ['pageTitle' => $page->title])

@php
    // Shipping amounts follow the CMS settings.
    $body = strtr($page->body, [
        '{free_shipping}' => rp(money_setting('free_shipping')),
        '{shipping_reg}' => rp(money_setting('shipping_reg')),
        '{shipping_exp}' => rp(money_setting('shipping_exp')),
    ]);
@endphp

@section('content')
<section class="band pgh"><div class="wrap"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Help</div></div></section>
<section class="band" style="padding-top:10px"><div class="wrap info">
  <nav class="acn">@foreach ($pages as $pg)<a href="{{ route('info', $pg->key) }}" class="{{ $pg->key === $page->key ? 'on' : '' }}">{{ $pg->nav_label }}</a>@endforeach</nav>
  <div class="ib2">
    <h2>{{ $page->title }}</h2>
    {{-- Page body is HTML written by store admins in the CMS. --}}
    {!! $body !!}
    @if ($page->key === 'size')@include('info.partials.size-tables')@endif
  </div>
</div></section>
@endsection
