@extends('layouts.app', ['pageTitle' => 'Page not found'])

@section('content')
<section class="band"><div class="wrap empty"><h2 style="color:var(--k)">Page not found</h2><a class="btn" href="{{ route('home') }}" style="margin-top:18px">Back home</a></div></section>
@endsection
