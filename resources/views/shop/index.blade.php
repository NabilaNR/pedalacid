@extends('layouts.app', ['pageTitle' => $title])

@section('content')
<section class="band pgh" style="padding-bottom:0"><div class="wrap">
  <div class="crumb"><a href="{{ route('home') }}">Home</a> / {{ $crumb }}</div>
  <h1>{{ $title }}</h1><p>{{ $sub }}</p>

  @if (empty($base['cat']))
  <div class="chips">
    <a href="{{ request()->fullUrlWithoutQuery(['cat']) }}" class="{{ $f['cat'] ? '' : 'on' }}">All</a>
    @foreach ($cats as $c)<a href="{{ request()->fullUrlWithQuery(['cat' => [$c]]) }}" class="{{ count($f['cat']) === 1 && $f['cat'][0] === $c ? 'on' : '' }}">{{ $c }}</a>@endforeach
  </div>
  @endif

  <div class="tbar">
    <button type="button" class="fbtn" id="fopen">Filters</button>
    <span id="cnt">{{ $products->count() }} {{ Str::plural('product', $products->count()) }}</span>
    <label style="display:flex;align-items:center;gap:8px"><span class="sr">Sort by</span>
      <select name="sort" form="ff" aria-label="Sort products" data-autosubmit>
        @foreach (['feat' => 'Featured', 'new' => 'Newest', 'lo' => 'Price: low to high', 'hi' => 'Price: high to low', 'az' => 'Name A–Z'] as $k => $v)<option value="{{ $k }}" @selected($f['sort'] === $k)>{{ $v }}</option>@endforeach
      </select>
    </label>
  </div>

  <div class="shop">
    <aside class="fl" id="fl" aria-label="Filters">
      <form id="ff" method="get" action="{{ url()->current() }}" data-autosubmit>
        <div class="flx"><h3 style="font-size:22px">Filters</h3><button type="button" class="ib" id="fclose" aria-label="Close filters"><svg viewBox="0 0 24 24"><path d="M5 5l14 14M19 5 5 19"/></svg></button></div>
        @if (empty($base['cat']))
        <div class="fg"><h4>Category</h4>
          @foreach ($cats as $c)<label><input type="checkbox" name="cat[]" value="{{ $c }}" @checked(in_array($c, $f['cat']))> {{ $c }} <span style="color:var(--g);margin-left:auto">{{ $pool->where('category', $c)->count() }}</span></label>@endforeach
        </div>
        @endif
        <div class="fg"><h4>Size</h4><div class="szs">
          @foreach ($sizes as $s)<label><input type="checkbox" name="size[]" value="{{ $s }}" @checked(in_array($s, $f['size']))>{{ $s }}</label>@endforeach
        </div></div>
        <div class="fg"><h4>Colour</h4><div class="cls">
          @foreach ($colors as $k)<label style="background:{{ config("store.colors.$k.h") }}" title="{{ color_name($k) }}"><input type="checkbox" name="color[]" value="{{ $k }}" @checked(in_array($k, $f['color']))><span class="sr">{{ color_name($k) }}</span></label>@endforeach
        </div></div>
        <a class="clr" href="{{ url()->current() }}">Clear all filters</a>
        <noscript><button class="btn full">Apply filters</button></noscript>
        <button type="button" class="btn full flx" id="fdone" style="margin-top:10px">Show results</button>
      </form>
    </aside>
    <div>
      <div class="grid" id="pgrid">
        @forelse ($products as $p)
          @include('partials.card')
        @empty
          <div class="empty" style="grid-column:1/-1">No products match these filters.<br><a class="btn ghost" style="margin-top:16px" href="{{ url()->current() }}">Clear filters</a></div>
        @endforelse
      </div>
    </div>
  </div>
</div></section>
@endsection
