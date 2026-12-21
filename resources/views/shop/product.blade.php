@extends('layouts.app', ['pageTitle' => $p->name])

@section('content')
<section class="band" style="padding-top:20px"><div class="wrap">
  <div class="crumb"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('shop') }}">Shop</a> / {{ $p->category }}</div>
  <div class="pd">
    <div class="gal" id="gal">@include('partials.gallery', ['color' => $color])</div>
    <div class="pi">
      @include('partials.product-form', ['full' => true])

      @if ($r = $p->ratings())
      <div class="perf"><div class="lb"><span>Performance</span><span class="mono" style="color:var(--g)">Rated 1–5</span></div>
        @foreach ($r as [$k, $v])<div class="pf"><span>{{ $k }}</span><i><b style="width:{{ $v * 20 }}%"></b></i><span class="mono">{{ $v }}/5</span></div>@endforeach
      </div>
      @endif

      <details class="ac" open><summary>Description</summary><div class="acb">{{ $p->description }}</div></details>
      <details class="ac"><summary>Material</summary><div class="acb">{{ $p->material }}<br>Made in a certified partner factory, tested in tropical heat and humidity.</div></details>
      <details class="ac"><summary>Specifications</summary><div class="acb"><table class="spec"><tbody>
        @foreach (config("store.specs.{$p->type}", []) as [$k, $v])<tr><td>{{ $k }}</td><td>{{ $v }}</td></tr>@endforeach
        <tr><td>Collection</td><td>{{ $p->collectionName() }}</td></tr><tr><td>Product code</td><td>{{ strtoupper($p->slug) }}</td></tr>
      </tbody></table></div></details>
      <details class="ac"><summary>Shipping &amp; returns</summary><div class="acb">Free regular shipping across Indonesia on orders over {{ rp(money_setting('free_shipping')) }}. Express delivery in 1–2 working days. Unworn items can be returned within 30 days.</div></details>
    </div>
  </div>
</div></section>

<section class="band" style="background:var(--o)"><div class="wrap">
  <div class="sech"><h2>Complete the kit</h2></div>
  <div class="grid">@foreach ($related as $p)@include('partials.card')@endforeach</div>
</div></section>
@endsection
