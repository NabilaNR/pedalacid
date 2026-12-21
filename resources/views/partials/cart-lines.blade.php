@foreach ($cart->lines() as $l)
<div class="ln">
  <a class="im" href="{{ route('product', $l->product) }}">{!! art($l->product, $l->color) !!}</a>
  <div>
    <div class="bt"><h4>{{ $l->product->name }}</h4><b style="font-size:15px">{{ rp($l->total) }}</b></div>
    <div class="m">{{ color_name($l->color) }} · {{ $l->size }}</div>
    <div class="bt">
      <form method="post" action="{{ route('cart.update') }}" data-ajax>
        @csrf @method('PATCH')<input type="hidden" name="key" value="{{ $l->key }}">
        <div class="qty"><button name="delta" value="-1" aria-label="Decrease quantity">−</button><span>{{ $l->qty }}</span><button name="delta" value="1" aria-label="Increase quantity">+</button></div>
      </form>
      <form method="post" action="{{ route('cart.remove') }}" data-ajax>
        @csrf @method('DELETE')<input type="hidden" name="key" value="{{ $l->key }}">
        <button class="rm">Remove</button>
      </form>
    </div>
  </div>
</div>
@endforeach
