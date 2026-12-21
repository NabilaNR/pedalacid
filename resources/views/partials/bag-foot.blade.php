@unless ($cart->isEmpty())
    @include('partials.summary', ['ship' => 0])
    <a class="btn full" href="{{ route('checkout') }}" style="margin-top:16px">Checkout</a>
    <a class="btn ghost full" href="{{ route('cart') }}" style="margin-top:8px">View bag</a>
@endunless
