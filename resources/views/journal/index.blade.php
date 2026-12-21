@extends('layouts.app', ['pageTitle' => 'Journal'])

@section('content')
<section class="band pgh"><div class="wrap"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Journal</div><h1>Journal</h1><p>Ride reports, culture and the thinking behind the kit.</p></div></section>
<section class="band" style="padding-top:20px"><div class="wrap">
  @if ($j0 = $journal->first())
    <div class="edi"><a class="big" href="{{ route('journal.show', $j0) }}">{!! scene($j0->scene) !!}</a><div><div class="kick">{{ $j0->kicker }} · {{ $j0->dateLabel() }}</div><h2>{{ $j0->title }}</h2><p>{{ $j0->excerpt }}</p><a class="btn ghost" href="{{ route('journal.show', $j0) }}">Read the story</a></div></div>
    <div class="jl">@foreach ($journal->slice(1) as $j)@include('partials.journal-card', ['excerpt' => true])@endforeach</div>
  @else
    <p class="empty">No stories yet.</p>
  @endif
</div></section>
@endsection
