@if ($cart->isEmpty())
    @include('partials.empty-bag')
@else
    @include('partials.cart-lines')
@endif
