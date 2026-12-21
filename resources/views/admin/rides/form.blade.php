@extends('admin.layout', ['title' => $ride->exists ? $ride->city.' ride' : 'New ride'])

@section('content')
<div class="crumb"><a href="{{ route('admin.rides.index') }}">Rides</a> / {{ $ride->exists ? 'Edit' : 'New' }}</div>
<div class="top"><h1>{{ $ride->exists ? $ride->city.' ride' : 'New ride' }}</h1></div>

<form method="post" action="{{ $ride->exists ? route('admin.rides.update', $ride) : route('admin.rides.store') }}" class="card" style="max-width:720px">
  @csrf @if ($ride->exists) @method('PUT') @endif
  <div class="fg">
    <label class="fld">City<input name="city" value="{{ old('city', $ride->city) }}" required>@error('city')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">Date<input type="date" name="ride_date" value="{{ old('ride_date', $ride->ride_date?->format('Y-m-d')) }}" required>@error('ride_date')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld w">Start point<input name="start_point" value="{{ old('start_point', $ride->start_point) }}" required>@error('start_point')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">Distance<div class="prefix"><input type="number" name="distance_km" min="1" value="{{ old('distance_km', $ride->distance_km) }}" required><span style="padding:0 12px 0 0">km</span></div>@error('distance_km')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="chk" style="align-self:end"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $ride->is_active))> Show on the website</label>
  </div>
  @if ($ride->exists)<p class="muted" style="margin:14px 0 0">{{ $ride->signups_count }} {{ Str::plural('rider', $ride->signups_count) }} signed up.</p>@endif
  <div class="actions" style="margin-top:18px"><button class="btn">{{ $ride->exists ? 'Save ride' : 'Add ride' }}</button><a class="btn ghost" href="{{ route('admin.rides.index') }}">Cancel</a></div>
</form>
@if ($ride->exists)
<form method="post" action="{{ route('admin.rides.destroy', $ride) }}" data-confirm="Delete the {{ $ride->city }} ride and its sign-ups?" style="margin-top:16px">@csrf @method('DELETE')<button class="btn danger">Delete ride</button></form>
@endif
@endsection
