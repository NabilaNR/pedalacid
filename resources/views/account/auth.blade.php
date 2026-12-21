@extends('layouts.app', ['pageTitle' => 'Account'])

@section('content')
<section class="band pgh"><div class="wrap"><h1>Account</h1><p>Sign in to see your orders, saved items and details.</p></div></section>
<section class="band" style="padding-top:10px"><div class="wrap auth">
  <form method="post" action="{{ route('login.store') }}" class="fm">
    @csrf
    <h2>Sign in</h2>
    <label>Email<input name="email" type="email" required autocomplete="email" value="{{ old('email') }}" class="{{ $errors->login->has('email') ? 'bad' : '' }}">@if ($errors->login->has('email'))<span class="fe">{{ $errors->login->first('email') }}</span>@endif</label>
    <label>Password<input name="password" type="password" required autocomplete="current-password"></label>
    <label class="chk2"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
    <button class="btn full">Sign in</button>
  </form>
  <form method="post" action="{{ route('register') }}" class="fm">
    @csrf
    <h2>Create an account</h2>
    <label>Full name<input name="name" required autocomplete="name" value="{{ old('name') }}" class="{{ $errors->register->has('name') ? 'bad' : '' }}">@if ($errors->register->has('name'))<span class="fe">{{ $errors->register->first('name') }}</span>@endif</label>
    <label>Email<input name="email" type="email" required autocomplete="email" class="{{ $errors->register->has('email') ? 'bad' : '' }}">@if ($errors->register->has('email'))<span class="fe">{{ $errors->register->first('email') }}</span>@endif</label>
    <label>Password<input name="password" type="password" required autocomplete="new-password" minlength="8" class="{{ $errors->register->has('password') ? 'bad' : '' }}">@if ($errors->register->has('password'))<span class="fe">{{ $errors->register->first('password') }}</span>@endif</label>
    <label>Confirm password<input name="password_confirmation" type="password" required autocomplete="new-password"></label>
    <button class="btn ghost full">Create account</button>
    <p class="note">Your bag, wishlist and any orders placed in this browser move to your account.</p>
  </form>
</div></section>
@endsection
