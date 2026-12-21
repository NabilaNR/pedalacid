<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $title ?? 'Admin' }} · PEDALACID CMS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
@php
    $open = \App\Models\Order::where('status', 'Processing')->count();
    $nav = [
        'Store' => [
            ['admin.dashboard', 'Dashboard', 'admin.dashboard', null],
            ['admin.orders.index', 'Orders', 'admin.orders.*', $open ?: null],
            ['admin.products.index', 'Products', 'admin.products.*', null],
            ['admin.customers.index', 'Customers', 'admin.customers.*', null],
            ['admin.subscribers.index', 'Newsletter', 'admin.subscribers.*', null],
        ],
        'Content' => [
            ['admin.articles.index', 'Journal', 'admin.articles.*', null],
            ['admin.rides.index', 'Rides', 'admin.rides.*', null],
            ['admin.pages.index', 'Help pages', 'admin.pages.*', null],
            ['admin.settings.edit', 'Homepage & shipping', 'admin.settings.*', null],
        ],
    ];
@endphp
<body>
<div class="mbar"><button type="button" id="menuBtn" aria-label="Open menu">☰</button><b>PEDALACID CMS</b><span></span></div>
<div class="shell">
  <aside class="side" id="side">
    <a class="brand" href="{{ route('admin.dashboard') }}">PEDALACID <small>CMS</small></a>
    @foreach ($nav as $group => $items)
      <div class="grp">{{ $group }}</div>
      @foreach ($items as [$route, $label, $pattern, $badge])
        <a class="nv {{ request()->routeIs($pattern) ? 'on' : '' }}" href="{{ route($route) }}">{{ $label }}@if ($badge)<span class="pill" title="Orders to process">{{ $badge }}</span>@endif</a>
      @endforeach
    @endforeach
    <div class="foot">
      <span class="muted">Signed in as<br><b style="color:#fff">{{ auth()->user()->name }}</b></span>
      <a href="{{ route('home') }}" target="_blank" rel="noopener">View store ↗</a>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button>Sign out</button></form>
    </div>
  </aside>
  <main class="main">
    @if (session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="flash bad" role="alert">Please check the highlighted fields.</div>@endif
    @yield('content')
  </main>
</div>
<script>
document.getElementById('menuBtn').addEventListener('click', () => document.getElementById('side').classList.toggle('open'));
document.addEventListener('submit', e => { const m = e.target.dataset.confirm; if (m && !confirm(m)) e.preventDefault(); });
</script>
@stack('scripts')
</body>
</html>
