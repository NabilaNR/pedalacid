@extends('layouts.app', ['pageTitle' => $j->title])

@section('content')
<section class="band"><article class="art">
  <div class="crumb"><a href="{{ route('journal') }}">Journal</a> / {{ $j->kicker }}</div>
  <h1 style="font-size:clamp(36px,5vw,64px)">{{ $j->title }}</h1>
  <p style="color:var(--g);font-size:14px">{{ $j->dateLabel() }}@unless ($j->is_published) · <b>Draft (only admins can see this)</b>@endunless</p>
  <div class="hi">{!! scene($j->scene) !!}</div>
  @foreach ($j->paragraphs() as $para)<p>{{ $para }}</p>@endforeach
  <div style="border-top:1px solid var(--line);margin-top:40px;padding-top:28px">
    <div class="sech"><h2 style="font-size:30px">Ride in it</h2></div>
    <div class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">@foreach ($products as $p)@include('partials.card')@endforeach</div>
  </div>
</article></section>
@endsection
