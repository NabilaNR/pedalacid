@if ($q !== '')
  @forelse ($results as $p)
    <a href="{{ route('product', $p) }}"><div class="im">{!! art($p) !!}</div><b>{{ $p->name }}</b><br>{{ rp($p->price) }}</a>
  @empty
    <p style="color:var(--g)">No results for “{{ $q }}”.</p>
  @endforelse
@endif
