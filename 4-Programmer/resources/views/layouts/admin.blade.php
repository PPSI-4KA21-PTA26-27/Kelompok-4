<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') – rentlaptop.id</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/effects.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="adm">
<header class="ah"><div class="br"><i class="bi bi-laptop"></i>rentlaptop.id <small>/ Admin</small></div><div class="un">{{ auth()->user()->name }}</div></header>
<div class="aw">
  <aside class="sb">
    <div class="lb">RUANG KERJA</div>
    <a class="mn {{ request()->routeIs('admin.pemesanan*') ? 'on' : '' }}" href="{{ route('admin.pemesanan') }}"><i class="bi bi-clipboard-check"></i> Pemesanan</a>
    <a class="mn {{ request()->routeIs('admin.laptop*') ? 'on' : '' }}" href="{{ route('admin.laptop') }}"><i class="bi bi-laptop"></i> Data Laptop</a>
    <a class="mn {{ request()->routeIs('admin.ulasan*') ? 'on' : '' }}" href="{{ route('admin.ulasan') }}"><i class="bi bi-chat-square-text"></i> Ulasan</a>
    <hr>
    <a class="ln" href="{{ route('beranda') }}" target="_blank" rel="noopener" style="font-size:12px;color:var(--mut)">Lihat website ↗</a>
    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="ln">Keluar</button></form>
    <div class="ses"><i class="bi bi-clock" style="font-size:18px"></i><br>Sesi berakhir setelah 30 menit tidak aktif.</div>
  </aside>
  <main class="ac">
    @if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
    @if(session('gagal'))<div class="er2" role="alert">{{ session('gagal') }}</div>@endif
    @yield('content')
  </main>
</div>
<script src="{{ asset('js/effects.js') }}"></script>
</body>
</html>
