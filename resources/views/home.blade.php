@extends('layouts.app')

@use('App\Support\Art')

@section('content')
<section class="hero">{!! scene('hero') !!}
  <div class="tx"><h1>{{ setting('hero_title') }}<br><em>{{ setting('hero_title_em') }}</em></h1><p>{!! nl2br(e(setting('hero_subtitle'))) !!}</p><a class="btn wht pill" href="{{ route('shop') }}" style="margin-top:28px">{{ setting('hero_cta') }}{!! Art::ARROW !!}</a></div>
  @if ($nextRide)<div class="next"><span class="mono">Next ride</span><span class="chk"></span><b style="font-weight:500">{{ $nextRide->city }}</b><span class="dim">{{ $nextRide->dateLabel() }}</span><a class="btn wht" href="{{ route('rides') }}">Join the ride</a></div>@endif
</section>

<section class="camp">
  <a class="ctile ctb" href="{{ route('product', 'j-core') }}">
    <div class="ctx"><span class="mono">Engineered for speed</span><h2>Core Aero<br><em>Jersey.</em></h2><p>Dimpled aero front, open-mesh back and laser-cut sleeves. Our fastest everyday jersey.</p>@include('partials.pill', ['t' => 'Shop now'])</div>
    <div class="ctv">{!! Art::radar([['Aero', 5], ['Breathability', 4], ['Fit', 5], ['Recycled', 4], ['Weight', 4]]) !!}<div class="ctj">{!! art($products['j-core'], 'black') !!}</div></div>
  </a>
  <div class="cs">
    <a class="ctile ctd" href="{{ route('product', 'k-shell') }}">{!! art($products['k-shell'], 'black', 'life') !!}<div class="ctx"><span class="mono">New: rain season</span><h3>Storm Shell Jacket</h3><p>Waterproof to 20,000 mm. Packs into its own pocket.</p>@include('partials.pill', ['t' => 'Shop now'])</div></a>
    <a class="ctile ctl" href="{{ route('info', 'size') }}"><div class="ctx"><span class="mono">Fit guide</span><h3>Find your size<br>in two minutes.</h3><p>Race fit, relaxed fit and the measurements that matter.</p>@include('partials.pill', ['t' => 'See the guide'])</div>{!! Art::tape() !!}</a>
  </div>
</section>

<section class="band"><div class="wrap">
  <div class="sech"><h2>New arrivals.<br><em>Just landed.</em></h2><div style="display:flex;gap:16px;align-items:center"><a href="{{ route('shop', ['sort' => 'new']) }}">View all</a>@include('partials.arrows', ['id' => 'rowNew'])</div></div>
  <div class="row" id="rowNew">@foreach ($newArrivals as $p)@include('partials.card')@endforeach</div>
  <p class="note">Sample products, prices and illustrated product art for the PEDALACID concept store.</p>
</div></section>

<section class="band" style="padding-top:0"><div class="wrap">
  <div class="sech"><h2>Prepare for<br><em>the conditions.</em></h2>@include('partials.arrows', ['id' => 'rowCond'])</div>
  <div class="row cdr" id="rowCond">
    @foreach (config('store.conditions') as $k => $c)
      <a class="cd" href="{{ route('condition', $k) }}" style="color:{{ $c['fg'] }}">{!! Art::condition($k) !!}<div class="cdt"><span class="mono">{{ count($c['ids']) }} pieces</span><h3>{{ $c['n'] }}</h3><p>{{ $c['d'] }}</p>@include('partials.pill', ['t' => $c['s']])</div></a>
    @endforeach
  </div>
</div></section>

@include('partials.rides', ['rides' => $rides, 'joined' => $joined])

<section class="band" style="background:var(--o)"><div class="wrap">
  <div class="sech"><h2>Best sellers.<br><em>Rider favourites.</em></h2><a href="{{ route('shop') }}">Shop all</a></div>
  <div class="grid">@foreach ($bestSellers as $p)@include('partials.card')@endforeach</div>
</div></section>

<section class="band"><div class="wrap">
  <div class="sech"><h2>Shop the look.<br><em>Kit, head to toe.</em></h2>@include('partials.arrows', ['id' => 'rowLook'])</div>
  <div class="row lkr" id="rowLook">
    @foreach ($looks as $l)
      <article class="lk"><div class="lki">{!! scene($l->s) !!}<span class="mono lkt">{{ $l->t }}</span></div>
        <div class="lkp">
          @foreach ($l->products as $p)
            <div class="lr"><a class="lrm" href="{{ route('product', $p) }}" aria-label="{{ $p->name }}">{!! art($p) !!}</a><div><a href="{{ route('product', $p) }}">{{ $p->name }}</a><span>{{ rp($p->price) }}</span></div>@include('partials.quick-add', ['p' => $p, 'class' => 'lqa', 'label' => 'Quick add'])</div>
          @endforeach
        </div>
      </article>
    @endforeach
  </div>
</div></section>

<section class="band cats"><div class="wrap">
  <div class="ch mono">Popular categories</div>
  <div class="cg">
    <ul class="cw">@foreach ($categories as $c)<li><a href="{{ route('category', $c->slug) }}" data-cp="{{ $c->slug }}" class="{{ $loop->first ? 'on' : '' }}">{{ $c->label }}<small>{{ $c->count }}</small></a></li>@endforeach</ul>
    <div class="cpv" id="cpv">
      @foreach ($categories as $c)
        <a href="{{ route('product', $c->preview) }}" class="cpi" data-cpv="{{ $c->slug }}" @unless ($loop->first) hidden @endunless>{!! art($c->preview) !!}<div><b>{{ $c->preview->name }}</b><span>{{ rp($c->preview->price) }}</span></div></a>
      @endforeach
    </div>
  </div>
</div></section>

<section class="band" style="padding-top:0"><div class="wrap">
  <div class="sech"><h2>Collections.<br><em>Four ways to ride.</em></h2><a href="{{ route('collections') }}">All collections</a></div>
  <div class="cols">
    @foreach (['altitude', 'nocturne', 'offduty'] as $k)
      @php $c = config("store.collections.$k"); @endphp
      <a class="colt" href="{{ route('collection', $k) }}"><div class="ca">{!! scene($c['s']) !!}</div><div class="t"><h3>{{ $c['n'] }}</h3><ul class="mood">@foreach ($c['w'] as $w)<li>{{ $w }}</li>@endforeach</ul><p>{{ $c['d'] }}</p><span>Shop {{ $c['n'] }}</span></div></a>
    @endforeach
  </div>
</div></section>

<section class="band dark stmt"><div class="wrap">
  <h2>{{ setting('statement') }}</h2>
  <span class="mono">Performance apparel · since the first dawn ride</span>
  <div class="facts"><div><b>30</b><span>Day free returns</span></div><div><b>2 yr</b><span>Crash replacement on bibs</span></div><div><b>70%</b><span>Recycled fibres across the range</span></div></div>
  <a class="btn gw" href="{{ route('info', 'about') }}" style="margin-top:36px">Our story</a>
</div></section>

<section class="band"><div class="wrap">
  @if ($j0 = $journal->first())
  <div class="edi"><a class="big" href="{{ route('journal.show', $j0) }}" aria-label="{{ $j0->title }}">{!! scene($j0->scene) !!}</a><div><div class="kick">Journal · {{ $j0->kicker }}</div><h2>{{ $j0->title }}</h2><p>{{ $j0->excerpt }}</p><a class="btn ghost" href="{{ route('journal.show', $j0) }}">Read the story</a></div></div>
  <div class="jl">@foreach ($journal->slice(1) as $j)@include('partials.journal-card')@endforeach</div>
  @endif
</div></section>

<section class="mw">
  <a class="mwt" href="{{ route('men') }}">{!! art($products['j-noc'], 'black', 'life') !!}<h2>Men{!! Art::ARROW !!}</h2></a>
  <a class="mwt" href="{{ route('women') }}">{!! art($products['j-crit'], 'lime') !!}<h2 style="color:var(--ink2)">Women{!! Art::ARROW !!}</h2></a>
</section>

<section class="band pk2"><div class="wrap pkg">
  @foreach ([
      ['Free shipping', 'On orders over '.rp(money_setting('free_shipping')).' across Indonesia', '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>'],
      ['Free returns', '30 days to return unworn kit with tags', '<path d="M4 12a8 8 0 1 0 3-6.2M4 4v4h4"/>'],
      ['Crash replacement', '50% off new bibs within two years of purchase', '<path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>'],
  ] as [$t, $d, $ic])
    <a href="{{ route('info', 'shipping') }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $ic !!}</svg><div><b>{{ $t }}</b><span>{{ $d }}</span></div></a>
  @endforeach
</div></section>

<section class="band nl"><div class="wrap"><div class="in">
  <h2>Ready?<br><em>Join the early group.</em></h2>
  <div><p>First access to drops, ride invites and the journal.</p>
    <form method="post" action="{{ route('newsletter') }}" data-ajax data-reset>@csrf<label class="sr" for="nlEmail">Email address</label><input id="nlEmail" name="email" type="email" required placeholder="Your email…" autocomplete="email"><button>Sign up →</button></form>
    <small>@error('email'){{ $message }}@else We only send the good stuff. Unsubscribe any time.@enderror</small>
  </div>
</div></div></section>
@endsection
