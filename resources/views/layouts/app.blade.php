<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($pageTitle) ? $pageTitle.' · ' : '' }}PEDALACID store</title>
<meta name="description" content="PEDALACID: premium cycling apparel and lifestyle. Jerseys, bib shorts, jackets, base layers, accessories and casual wear.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
@php
    $nav = ['home' => 'Home', 'men' => 'Men', 'women' => 'Women', 'collections' => 'Collections', 'accessories' => 'Accessories', 'journal' => 'Journal'];
    $isOn = fn ($r) => request()->routeIs($r) || ($r === 'collections' && request()->routeIs('collection')) || ($r === 'journal' && request()->routeIs('journal.show'));
    $marquee = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) setting('marquee')))));
@endphp
<body class="{{ request()->routeIs('home') ? 'home ovr' : '' }}" @yield('body_attrs')>

<header class="top">
  <div class="mq" aria-label="Announcements"><div class="mqi">@foreach ([...$marquee, ...$marquee] as $m)<span>{{ $m }}</span><i>✦</i>@endforeach</div></div>
  <div class="hd">
    <div class="hl" style="display:flex;align-items:center">
      <button class="ib burger" id="burger" aria-label="Open menu"><svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg></button>
      <nav class="nav" id="nav" aria-label="Main">
        @foreach ($nav as $r => $label)<a href="{{ route($r) }}" class="{{ $isOn($r) ? 'on' : '' }}">{{ $label }}</a>@endforeach
      </nav>
    </div>
    <a class="logo" href="{{ route('home') }}" aria-label="PEDALACID home"><svg class="mk" viewBox="0 0 26 26"><circle cx="13" cy="13" r="11" fill="none" stroke="currentColor" stroke-width="2.6"/><path d="M6 19 L20 7" stroke="currentColor" stroke-width="2.6"/><circle cx="13" cy="13" r="4" fill="#c8ff2e" stroke="currentColor" stroke-width="1.8"/></svg>PEDALACID</a>
    <div class="ic">
      <span class="loc hide-s">ID / IDR</span><a class="txt hide-s" href="{{ route('info', 'contact') }}">Help</a>
      <a class="ib" id="openSearch" href="{{ route('search') }}" aria-label="Search"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg></a>
      <a class="ib hide-s" href="{{ route('account') }}" aria-label="Account"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg></a>
      <a class="ib hide-s" href="{{ route('wishlist') }}" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.4-7.5 10-7.5 10Z"/></svg><span class="ct" id="wishCt">{{ $wish->count() ?: '' }}</span></a>
      <a class="ib" id="openBag" href="{{ route('cart') }}" aria-label="Shopping bag"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="ct" id="bagCt">{{ $cart->count() ?: '' }}</span></a>
    </div>
  </div>
</header>

<div class="srch" id="srch" role="dialog" aria-label="Search">
  <div class="wrap">
    <form class="srow" action="{{ route('search') }}" method="get" role="search"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg><input id="q" name="q" type="search" placeholder="Search jerseys, bibs, jackets…" autocomplete="off" aria-label="Search products"><button type="button" class="ib" id="closeSearch" aria-label="Close search"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 5l14 14M19 5 5 19"/></svg></button></form>
    <div class="shint">Popular: @foreach (['jersey' => 'Jersey', 'bib' => 'Bib shorts', 'reflective' => 'Reflective', 'merino' => 'Merino', 'cap' => 'Cap'] as $k => $v)<button type="button" data-q="{{ $k }}">{{ $v }}</button>@endforeach</div>
    <div class="sres" id="sres"></div>
  </div>
</div>

<div class="drawer l" id="menuD"><div class="sh" data-close></div><div class="pn">
  <div class="dh"><span class="logo" style="font-size:19px">PEDALACID</span><button class="ib" data-close aria-label="Close menu"><svg viewBox="0 0 24 24"><path d="M5 5l14 14M19 5 5 19"/></svg></button></div>
  <div class="db"><nav class="mnav">@foreach ($nav as $r => $label)<a href="{{ route($r) }}">{{ $label }}</a>@endforeach</nav>
  <div class="mnav2"><a href="{{ route('account') }}">Account &amp; orders</a><a href="{{ route('wishlist') }}">Wishlist</a><a href="{{ route('info', 'size') }}">Size guide</a><a href="{{ route('info', 'contact') }}">Contact us</a></div></div>
</div></div>

<div class="drawer r" id="bagD"><div class="sh" data-close></div><div class="pn">
  <div class="dh"><h3>Your bag</h3><button class="ib" data-close aria-label="Close bag"><svg viewBox="0 0 24 24"><path d="M5 5l14 14M19 5 5 19"/></svg></button></div>
  <div class="db" id="bagBody">@include('partials.bag-body')</div>
  <div class="df" id="bagFoot">@include('partials.bag-foot')</div>
</div></div>

<main id="app"><div class="view">@yield('content')</div></main>

<footer class="band">
  <div class="wrap">
    <div class="ft">
      <div>
        <h4>About PEDALACID</h4>
        <p style="max-width:40ch;margin:0;font-size:15px">Premium cycling apparel built for long road days and the city rides in between. Designed for the ride, made for the culture around it.</p>
        <a class="ig" href="https://www.instagram.com/pedalacid" rel="noopener"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/></svg>&#64;pedalacid on Instagram</a>
      </div>
      <div><h4>Shop</h4><ul><li><a href="{{ route('men') }}">Men</a></li><li><a href="{{ route('women') }}">Women</a></li><li><a href="{{ route('collections') }}">Collections</a></li><li><a href="{{ route('accessories') }}">Accessories</a></li><li><a href="{{ route('journal') }}">Journal</a></li></ul></div>
      <div><h4>Help</h4><ul><li><a href="{{ route('info', 'contact') }}">Contact us</a></li><li><a href="{{ route('info', 'shipping') }}">Shipping &amp; returns</a></li><li><a href="{{ route('info', 'size') }}">Size guide</a></li><li><a href="{{ route('info', 'faq') }}">FAQ</a></li></ul></div>
      <div><h4>Company</h4><ul><li><a href="{{ route('info', 'about') }}">About PEDALACID</a></li><li><a href="{{ route('info', 'privacy') }}">Privacy policy</a></li><li><a href="{{ route('info', 'terms') }}">Terms &amp; conditions</a></li><li><a href="{{ route('account') }}">Account</a></li></ul></div>
    </div>
    <div class="big" aria-hidden="true">PEDALACID</div>
    <div class="fb"><span>© {{ date('Y') }} PEDALACID. All rights reserved.</span><span>Shipping to: Indonesia (IDR)</span><span>Concept store · sample products, prices and art</span></div>
  </div>
</footer>

<div class="modal" id="modal" role="dialog" aria-modal="true"><div class="sh" data-mclose></div><div class="mb"><button class="ib x" data-mclose aria-label="Close"><svg viewBox="0 0 24 24"><path d="M5 5l14 14M19 5 5 19"/></svg></button><div id="mbody"></div></div></div>
<div class="toast" id="toast" role="status" aria-live="polite" @if (session('toast')) data-flash='@json(session('toast'))' @endif @if (session('open_bag')) data-open-bag @endif></div>
<div class="fsh" id="fsh"></div>
<template id="sgTpl"><div class="sgb"><h3>Size guide</h3><p class="note" style="margin-top:0">Body measurements in centimetres.</p>@include('info.partials.size-tables')</div></template>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
