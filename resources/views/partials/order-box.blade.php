<div class="oh">
  <div><b>{{ $order->number }}</b><br><span style="color:var(--g)">{{ $order->created_at->format('j M Y') }} · {{ $order->itemCount() }} items · {{ $order->payment_method }}</span></div>
  <div style="text-align:right"><span class="opill">{{ $order->status }}</span><br><b>{{ rp($order->total) }}</b></div>
</div>
<div class="th">@foreach ($order->items as $it)@if ($it->product)<div title="{{ $it->product_name }}">{!! art($it->product, $it->color) !!}</div>@endif @endforeach</div>
