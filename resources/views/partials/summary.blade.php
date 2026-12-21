@php
    $free = money_setting('free_shipping');
    $s = $cart->subtotal();
    $left = max(0, $free - $s);
    $ship = $ship ?? 0;
@endphp
<div class="fs">{{ $left ? "You're ".rp($left).' away from free shipping.' : 'Free regular shipping unlocked.' }}<div class="tr"><i style="width:{{ min(100, $s / $free * 100) }}%"></i></div></div>
<div class="sum">
  <div><span>Subtotal</span><span>{{ rp($s) }}</span></div>
  <div><span>Shipping</span><span id="sumShip">{{ $ship ? rp($ship) : ($s >= $free ? 'Free' : 'From '.rp(money_setting('shipping_reg'))) }}</span></div>
  <div class="t"><span>Total</span><span id="sumTotal">{{ rp($s + $ship) }}</span></div>
</div>
