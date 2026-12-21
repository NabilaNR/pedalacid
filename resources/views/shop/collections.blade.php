@extends('layouts.app', ['pageTitle' => 'Collections'])

@section('content')
<section class="band pgh"><div class="wrap"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Collections</div><h1>Collections</h1><p>Four capsules, each designed around a different kind of ride.</p></div></section>
<section class="band" style="padding-top:20px"><div class="wrap" style="display:grid;gap:16px">
  @foreach ($collections as $c)
  <div class="edi" style="{{ $loop->odd ? '' : 'direction:rtl' }}">
    <a class="big" href="{{ route('collection', $c->key) }}" aria-label="{{ $c->n }}">{!! scene($c->s) !!}</a>
    <div style="direction:ltr">
      <div class="kick">{{ $c->items->count() }} pieces</div><h2>{{ $c->n }}</h2><p>{{ $c->d }}</p>
      <div style="display:flex;gap:8px;margin:18px 0 22px">@foreach ($c->items->take(4) as $p)<a href="{{ route('product', $p) }}" style="width:72px;aspect-ratio:4/5;background:var(--o);display:block" aria-label="{{ $p->name }}">{!! art($p) !!}</a>@endforeach</div>
      <a class="btn" href="{{ route('collection', $c->key) }}">Shop {{ $c->n }}</a>
    </div>
  </div>
  @endforeach
</div></section>
@endsection
