@extends('admin.layout', ['title' => 'Homepage & shipping'])

@php $v = fn ($k) => old($k, $s[$k] ?? ''); @endphp

@section('content')
<div class="top"><div><h1>Homepage &amp; shipping</h1><p>Text on the homepage banner and shipping costs used at checkout.</p></div><a class="btn ghost" href="{{ route('home') }}" target="_blank" rel="noopener">View homepage ↗</a></div>

<form method="post" action="{{ route('admin.settings.update') }}" style="max-width:900px">
  @csrf @method('PUT')
  <div class="card"><h2>Hero banner</h2><div class="fg">
    <label class="fld">Headline<input name="hero_title" value="{{ $v('hero_title') }}" required>@error('hero_title')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">Headline, second line (grey)<input name="hero_title_em" value="{{ $v('hero_title_em') }}"></label>
    <label class="fld">Subtitle<textarea name="hero_subtitle" style="min-height:70px">{{ $v('hero_subtitle') }}</textarea><span class="hint">Line breaks are kept.</span></label>
    <label class="fld">Button text<input name="hero_cta" value="{{ $v('hero_cta') }}" required></label>
    <label class="fld w">Statement (dark section)<textarea name="statement" style="min-height:70px">{{ $v('statement') }}</textarea></label>
  </div></div>

  <div class="card"><h2>Announcement bar</h2>
    <label class="fld">Messages<textarea name="marquee" style="min-height:140px">{{ $v('marquee') }}</textarea><span class="hint">One message per line. They scroll across the lime bar at the top of every page.</span></label>
  </div>

  <div class="card"><h2>Shipping</h2><div class="fg">
    <label class="fld">Free regular shipping from<div class="prefix"><span>Rp</span><input type="number" name="free_shipping" min="0" step="1000" value="{{ $v('free_shipping') }}" required></div>@error('free_shipping')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">Regular (3–5 days)<div class="prefix"><span>Rp</span><input type="number" name="shipping_reg" min="0" step="1000" value="{{ $v('shipping_reg') }}" required></div>@error('shipping_reg')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">Express (1–2 days)<div class="prefix"><span>Rp</span><input type="number" name="shipping_exp" min="0" step="1000" value="{{ $v('shipping_exp') }}" required></div>@error('shipping_exp')<span class="err">{{ $message }}</span>@enderror</label>
  </div><p class="muted" style="font-size:12.5px;margin:12px 0 0">Changes apply to new checkouts; existing orders keep the cost they were placed with.</p></div>

  <div class="actions" style="margin-top:16px"><button class="btn">Save settings</button></div>
</form>
@endsection
