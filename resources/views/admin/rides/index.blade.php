@extends('admin.layout', ['title' => 'Rides'])

@section('content')
<div class="top"><div><h1>Rides</h1><p>Sunday social rides. The first two active rides appear on the homepage.</p></div><a class="btn" href="{{ route('admin.rides.create') }}">+ New ride</a></div>
<div class="tw"><table class="t"><thead><tr><th>City</th><th>Date</th><th>Start</th><th class="num">Distance</th><th class="num">Riders signed up</th><th>Status</th></tr></thead><tbody>
@forelse ($rides as $r)
  <tr>
    <td><a class="rowlink" href="{{ route('admin.rides.edit', $r) }}">{{ $r->city }}</a></td>
    <td>{{ $r->ride_date->format('D j M Y') }}@if ($r->ride_date->isPast()) <span class="muted">(past)</span>@endif</td>
    <td>{{ $r->start_point }}</td>
    <td class="num">{{ $r->distance_km }} km</td>
    <td class="num">{{ $r->signups_count }}</td>
    <td>@if ($r->is_active)<span class="bdg on">Shown</span>@else<span class="bdg off">Hidden</span>@endif</td>
  </tr>
@empty
  <tr><td colspan="6" class="empty">No rides yet.</td></tr>
@endforelse
</tbody></table></div>
@endsection
