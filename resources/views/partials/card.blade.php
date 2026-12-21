@php $saved = $wish->has($p->slug); @endphp
<article class="card">
  <div class="imw">
    <a class="im" href="{{ route('product', $p) }}" aria-label="{{ $p->name }}">{!! art($p, null, 'front', 'f') !!}{!! art($p, null, 'back', 'b') !!}@if ($p->is_new)<span class="bd n">New</span>@elseif ($p->is_bestseller)<span class="bd">Best seller</span>@endif</a>
    <button class="hrt {{ $saved ? 'on' : '' }}" data-w="{{ $p->slug }}" data-url="{{ route('wishlist.toggle', $p) }}" aria-label="Save {{ $p->name }} to wishlist" aria-pressed="{{ $saved ? 'true' : 'false' }}">{!! \App\Support\Art::HEART !!}</button>
    <div class="qv">
      <button class="q" data-qv="{{ route('product.quick', $p) }}" aria-label="Quick view {{ $p->name }}">Quick view</button>
      @include('partials.quick-add', ['p' => $p, 'class' => 'a', 'label' => 'Add to bag'])
    </div>
  </div>
  <div class="ci"><a href="{{ route('product', $p) }}">{{ $p->name }}</a><span class="pr">{{ rp($p->price) }}</span><span class="sw">@foreach ($p->colors as $k)<i class="dot" style="background:{{ config("store.colors.$k.h") }}" title="{{ color_name($k) }}"></i>@endforeach<span>{{ count($p->colors) > 1 ? count($p->colors).' colours' : color_name($p->colors[0]) }}</span></span></div>
</article>
