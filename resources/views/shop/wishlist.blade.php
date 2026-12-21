@extends('layouts.app', ['pageTitle' => 'Wishlist'])

@section('body_attrs') data-reload-on-wish @endsection

@section('content')
<section class="band pgh"><div class="wrap"><h1>Wishlist</h1><p>{{ $products->count() }} saved {{ Str::plural('item', $products->count()) }}</p></div></section>
<section class="band" style="padding-top:20px"><div class="wrap">
  @if ($products->isNotEmpty())
    <div class="grid">@foreach ($products as $p)@include('partials.card')@endforeach</div>
  @else
    <div class="empty">Nothing saved yet. Tap the heart on any product to keep it here.<br><a class="btn" href="{{ route('shop') }}" style="margin-top:16px">Browse the range</a></div>
  @endif
</div></section>
@endsection
