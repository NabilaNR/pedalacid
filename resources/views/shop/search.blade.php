@extends('layouts.app', ['pageTitle' => 'Search'])

@section('content')
<section class="band pgh"><div class="wrap"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Search</div><h1>Search</h1>
  <form method="get" action="{{ route('search') }}" class="srow" style="margin-top:24px" role="search"><input name="q" type="search" value="{{ $q }}" placeholder="Search jerseys, bibs, jackets…" aria-label="Search products"><button class="btn">Search</button></form>
</div></section>
<section class="band" style="padding-top:20px"><div class="wrap">
  @if ($q === '')
    <p class="empty">Type a product, fabric or collection to search.</p>
  @elseif ($results->isEmpty())
    <p class="empty">No results for “{{ $q }}”.</p>
  @else
    <p class="note" style="margin:0 0 20px">{{ $results->count() }} {{ Str::plural('result', $results->count()) }} for “{{ $q }}”</p>
    <div class="grid">@foreach ($results as $p)@include('partials.card')@endforeach</div>
  @endif
</div></section>
@endsection
