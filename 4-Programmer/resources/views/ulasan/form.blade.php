@extends('layouts.app')
@section('title', 'Tulis ulasan – rentlaptop.id')
@section('content')
<section class="page"><div class="wrap" style="max-width:720px">
  <div class="crumb"><a href="{{ route('ulasan.index') }}">Ulasan</a> / Tulis ulasan</div>
  <h1>Tulis ulasan</h1>
  <p class="lead">Ceritakan pengalamanmu menyewa laptop. Ulasan tampil langsung di website.</p>
  <form class="fcard" method="post" enctype="multipart/form-data" action="{{ route('ulasan.store') }}" novalidate>@csrf
    <div class="fld"><label for="nama">Nama *</label><input class="inp {{ $errors->has('nama') ? 'bad' : '' }}" id="nama" name="nama" value="{{ old('nama') }}" maxlength="80">@error('nama')<p class="ferr">{{ $message }}</p>@enderror</div>
    <div class="fld"><label for="peran">Peran / pekerjaan (opsional)</label><input class="inp g" id="peran" name="peran" value="{{ old('peran') }}" maxlength="80" placeholder="Mis. Mahasiswa, Desainer grafis"></div>
    <fieldset class="rate"><legend>Penilaian *</legend>
      <div class="rate-in">@for($i = 5; $i >= 1; $i--)<input type="radio" id="r{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating', 0) === $i)><label for="r{{ $i }}" title="{{ $i }} bintang">★</label>@endfor</div>
      @error('rating')<p class="ferr">{{ $message }}</p>@enderror</fieldset>
    <div class="fld"><label for="isi">Ulasanmu *</label><textarea class="inp {{ $errors->has('isi') ? 'bad' : '' }}" id="isi" name="isi" rows="5" maxlength="600" placeholder="Tulis pengalamanmu (10–600 karakter)">{{ old('isi') }}</textarea><p class="fh"><span id="hit">0</span>/600 karakter</p>@error('isi')<p class="ferr">{{ $message }}</p>@enderror</div>
    <div class="fld"><label for="foto">Foto (opsional)</label>
      <input class="inp g" id="foto" name="foto" type="file" accept="image/jpeg,image/png"><p class="fh">JPG / PNG, maksimal 2 MB. Pastikan foto tidak memuat data pribadi seperti plat nomor.</p>@error('foto')<p class="ferr">{{ $message }}</p>@enderror</div>
    <div class="fnote"><i class="bi bi-info-circle"></i><div><b>Periksa sebelum mengirim</b><span>Ulasan yang sudah dikirim tidak dapat diubah atau dihapus oleh pengirim. Jika ada kesalahan, hubungi admin.</span></div></div>
    <div class="row" style="gap:12px"><button class="btn">Kirim ulasan</button><a class="btn ghost" href="{{ route('ulasan.index') }}">Batal</a></div>
  </form>
</div></section>
<script>var t=document.getElementById('isi'),h=document.getElementById('hit');function c(){h.textContent=t.value.length}t.addEventListener('input',c);c();</script>
@endsection
