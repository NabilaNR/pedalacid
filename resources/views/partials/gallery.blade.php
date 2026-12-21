@foreach (['front', 'back', 'detail', 'life'] as $v)
<button type="button" class="g" data-zoom aria-label="Enlarge {{ $v }} view">{!! art($p, $color, $v) !!}</button>
@endforeach
