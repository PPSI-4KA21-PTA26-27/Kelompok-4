<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'rentlaptop.id – Sewa laptop tanpa ribet')</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/rentlaptop.css') }}">
<link rel="stylesheet" href="{{ asset('css/effects.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>
<header class="hdr" id="hdr"><div class="in">
  <a class="logo" href="{{ route('beranda') }}"><i class="bi bi-laptop"></i><span>rentlaptop<b>.id</b></span></a>
  <button class="burger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu"><i class="bi bi-list"></i></button>
  <nav class="nav" id="menu">
    <a href="{{ route('beranda') }}" @class(['on' => request()->routeIs('beranda')])>Beranda</a>
    <a href="{{ route('katalog') }}" @class(['on' => request()->routeIs('katalog', 'detail')])>Katalog</a>
    <a href="{{ route('informasi') }}" @class(['on' => request()->routeIs('informasi')])>Informasi Sewa</a>
    <a href="{{ route('tentang') }}" @class(['on' => request()->routeIs('tentang')])>Tentang Kami &amp; Kontak</a>
  </nav>
  <a class="btn-admin" href="{{ route('admin.login') }}"><i class="bi bi-lock"></i> Login Admin</a>
</div></header>
<main>@yield('content')</main>
@unless(View::hasSection('tanpa-footer'))
<footer class="ftr"><div class="wrap in">
  <div><div class="brand"><i class="bi bi-laptop"></i> rentlaptop.id</div><div class="sub">Sewa Laptop Jakarta &amp; Sekitarnya.</div><small>2026 @RENTLAPTOP.ID. All Rights Reserved.</small></div>
  <div class="kontak">Kontak Kami<br>
    <a href="https://wa.me/{{ config('rentlaptop.wa') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a><a href="{{ config('rentlaptop.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a></div>
</div></footer>
@endunless
<script src="{{ asset('js/effects.js') }}"></script>
</body>
</html>
