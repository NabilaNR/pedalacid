{{-- Colour, size and quantity picker. $full: product page (true) or quick view (false). --}}
@php $saved = $wish->has($p->slug); @endphp
<form method="post" action="{{ route('cart.add') }}" class="pform" data-ajax data-gallery="{{ route('product.gallery', $p) }}" data-close-modal>
  @csrf
  <input type="hidden" name="product" value="{{ $p->slug }}">
  @unless ($full)<div class="kick">{{ $p->category }}</div>@endunless
  @if ($full)<h1>{{ $p->name }}</h1>@else<h2 style="font-size:clamp(30px,3.4vw,46px)">{{ $p->name }}</h2>@endif
  <div class="pp">{{ rp($p->price) }}</div>
  @unless ($full)<p class="ds">{{ $p->description }}</p>@endunless

  <div class="lb"><span>Colour: <span data-cn style="font-weight:400">{{ color_name($color) }}</span></span></div>
  <div class="cls">
    @foreach ($p->colors as $k)
      <label style="background:{{ config("store.colors.$k.h") }}" title="{{ color_name($k) }}"><input type="radio" name="color" value="{{ $k }}" data-name="{{ color_name($k) }}" @checked($k === $color)><span class="sr">{{ color_name($k) }}</span></label>
    @endforeach
  </div>

  <div class="lb"><span>Size</span>@if (count($p->sizes) > 1)<button type="button" data-sg>Size guide</button>@endif</div>
  <div class="szs">
    @foreach ($p->sizes as $s)
      @php $off = $p->isSoldOut($s); @endphp
      <label class="{{ $off ? 'off' : '' }}"><input type="radio" name="size" value="{{ $s }}" @checked(count($p->sizes) === 1 || old('size') === $s) @disabled($off)>@if ($off)<span class="sr">{{ $s }} sold out</span><span aria-hidden="true">{{ $s }}</span>@else{{ $s }}@endif</label>
    @endforeach
  </div>

  <div class="lb"><span>Quantity</span></div>
  <div class="qty"><button type="button" data-qd="-1" aria-label="Decrease quantity">−</button><input type="number" name="quantity" value="1" min="1" max="9" aria-label="Quantity" readonly><button type="button" data-qd="1" aria-label="Increase quantity">+</button></div>

  <div class="act"><button class="btn" type="submit">Add to bag — {{ rp($p->price) }}</button><button type="button" class="wb {{ $saved ? 'on' : '' }}" data-w="{{ $p->slug }}" data-url="{{ route('wishlist.toggle', $p) }}" aria-label="Save to wishlist" aria-pressed="{{ $saved ? 'true' : 'false' }}">{!! \App\Support\Art::HEART !!}</button></div>
  <p class="note err" data-perr role="alert">{{ ($pick ?? false) ? 'Choose a size to add to your bag.' : $errors->first('size') }}</p>
  <div class="perks"><div>Free shipping over {{ rp(money_setting('free_shipping')) }}</div><div>30-day free returns</div><div>Ships from Jakarta in 24 hours</div></div>
  @unless ($full)<a href="{{ route('product', $p) }}" style="font-size:14px;font-weight:600">View full details →</a>@endunless
</form>
