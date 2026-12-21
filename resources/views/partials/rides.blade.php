<section class="band dark rides"><div class="wrap">
  <h2>Uniting riders.<br><em>City by city.</em></h2>
  <p class="rl">Free Sunday social rides with the PEDALACID crew across Indonesia. No-drop routes, regroups at every turn and coffee at the finish.</p>
  <div class="rstrip"><span class="chk"></span><span class="mono">Indonesia</span><i></i><span class="mono">+ beyond</span><span class="mono" style="margin-left:auto">Roll out 05:30 WIB</span></div>
  <div class="rg">
    @if ($rides->isEmpty())<p class="note" style="color:#8b8b85">No rides scheduled right now. Check back soon.</p>@endif
    @foreach ($rides as $i => $r)
    <article class="rc"><div class="rm">{!! \App\Support\Art::rideMap($i + 3) !!}</div>
      <div class="rt"><span class="mono">Upcoming ride:</span><b>{{ $r->dateLabel() }}</b></div>
      <h3>{{ $r->city }}</h3>
      <div class="rtab"><div><span class="mono">Start:</span>{{ $r->start_point }}</div><div><span class="mono">Distance:</span>{{ $r->distance_km }} KM</div></div>
      <form method="post" action="{{ route('rides.toggle', $r->city) }}" data-ajax data-ride>@csrf<button class="btn dk">{{ in_array($r->city, $joined) ? 'You are riding ✓' : 'Join the ride' }}</button></form>
      <div class="rlogo">PEDALACID<i>Ride</i></div>
    </article>
    @endforeach
  </div>
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-top:22px">
    @if ($all ?? false)<span></span>@else<a class="btn gw" href="{{ route('rides') }}">View ride calendar</a>@endif
    <span class="note" style="color:#6d6d67;margin:0">Sample ride calendar for the concept store.</span>
  </div>
</div></section>
