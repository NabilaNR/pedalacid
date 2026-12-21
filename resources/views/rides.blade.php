@extends('layouts.app', ['pageTitle' => 'Rides'])

@section('content')
<section class="band pgh"><div class="wrap"><div class="crumb"><a href="{{ route('home') }}">Home</a> / Rides</div></div></section>
@include('partials.rides', ['all' => true])
@endsection
