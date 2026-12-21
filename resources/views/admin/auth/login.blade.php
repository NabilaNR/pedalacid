<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Sign in · PEDALACID CMS</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="login">
  <form class="card" method="post" action="{{ route('admin.login.store') }}">
    @csrf
    <span class="brand">PEDALACID <small>CMS</small></span>
    <h1>Admin sign in</h1>
    <p>Manage products, orders and store content.</p>
    @if (session('admin_error'))<div class="flash bad">{{ session('admin_error') }}</div>@endif
    <div style="display:grid;gap:14px">
      <label class="fld">Email<input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="{{ $errors->has('email') ? 'bad' : '' }}">@error('email')<span class="err">{{ $message }}</span>@enderror</label>
      <label class="fld">Password<input name="password" type="password" required autocomplete="current-password"></label>
      <label class="chk"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
      <button class="btn" style="width:100%">Sign in</button>
      <a href="{{ route('home') }}" class="link" style="text-align:center">← Back to the store</a>
    </div>
  </form>
</div>
</body>
</html>
