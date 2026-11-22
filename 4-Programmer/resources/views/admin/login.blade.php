<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin – rentlaptop.id</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/effects.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body class="adm">
<div class="lg">
  <div class="kiri"><p>Panel pengelolaan khusus admin rentlaptop.id.</p><div class="m"><i class="bi bi-laptop"></i> rentlaptop.id</div></div>
  <form class="kanan" method="post" action="{{ route('admin.login.post') }}">@csrf
    <a class="back" href="{{ route('beranda') }}">← Kembali ke website</a>
    <div><div class="ey">AKSES ADMIN</div><h1>Selamat datang kembali.</h1><p style="color:var(--mut);font-size:14px;margin:0">Masuk untuk mengelola pemesanan dan katalog laptop.</p></div>
    <div><label class="f" for="u">Username</label><input class="in" id="u" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus></div>
    <div><label class="f" for="p">Password</label><div class="pw"><input class="in" id="p" name="password" type="password" autocomplete="current-password" required><button type="button" aria-label="Tampilkan password" onclick="var i=document.getElementById('p');i.type=i.type==='password'?'text':'password';this.firstElementChild.className='bi bi-eye'+(i.type==='password'?'-slash':'')"><i class="bi bi-eye-slash"></i></button></div></div>
    <button class="ab p w"><i class="bi bi-arrow-right"></i> Masuk ke dasbor</button>
    <hr style="border:0;border-top:1px solid var(--ln);width:100%;margin:0">
    <div class="nt"><i class="bi bi-info-circle"></i><div><b>Sesi admin</b><span>Untuk privasi data penyewa, sesi berakhir setelah 30 menit tidak aktif. Silakan masuk kembali untuk melanjutkan.</span></div></div>
    @if(session('gagal'))<div class="gagal" role="alert"><i class="bi bi-info-circle"></i><div><b>Username atau password salah</b><br><span style="color:var(--mut)">Periksa kembali data masuk, lalu coba lagi.</span></div></div>@endif
    @error('username')<div class="gagal" role="alert"><i class="bi bi-info-circle"></i><div><b>Isi username dan password</b></div></div>@enderror
    <small style="color:var(--mut);font-size:11px">Akses pengelolaan: Sandi Wahyudi</small>
  </form>
</div>
</body>
</html>
