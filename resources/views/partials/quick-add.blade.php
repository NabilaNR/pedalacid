{{-- One-size products go straight to the bag; others open the quick view to pick a size. --}}
@if (count($p->sizes) === 1)
<form method="post" action="{{ route('cart.add') }}" data-ajax style="display:contents">
  @csrf<input type="hidden" name="product" value="{{ $p->slug }}"><input type="hidden" name="size" value="{{ $p->sizes[0] }}">
  <button class="{{ $class }}" aria-label="Add {{ $p->name }} to bag">{{ $label }}</button>
</form>
@else
<button class="{{ $class }}" data-qv="{{ route('product.quick', ['product' => $p, 'pick' => 1]) }}" aria-label="Add {{ $p->name }} to bag">{{ $label }}</button>
@endif
