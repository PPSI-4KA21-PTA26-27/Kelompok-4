@extends('layouts.app')
@section('title', 'Katalog – rentlaptop.id')
@section('content')
@php $kat = request('kategori'); @endphp
<section class="kat"><div class="kwrap2">
  <div class="khead"><span>Katalog</span><h1>Laptop untuk setiap rencana.</h1><p>Pilih perangkat, cek ketersediaan, lalu ajukan sewa langsung ke admin.</p></div>
  <form class="kfilter" method="get" id="ff">
    <div class="kf-kat"><label>Kategori</label>
      <div class="kpills"><button name="kategori" value="" class="{{ $kat ? '' : 'on' }}">Semua</button>@foreach($kategori as $k)<button name="kategori" value="{{ $k->nama }}" class="{{ $kat === $k->nama ? 'on' : '' }}">{{ $k->nama }}</button>@endforeach</div></div>
    <div class="kf-st"><label for="s">Ketersediaan</label><select id="s" name="status" onchange="this.form.submit()"><option value="">Semua status</option>@foreach(['Tersedia','Sedang Disewa'] as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="kf-q"><label for="q">Cari laptop</label><div class="qbox"><input id="q" name="q" value="{{ request('q') }}" placeholder="Cari model laptop…"><button aria-label="Cari"><i class="bi bi-search"></i></button></div></div>
  </form>
  @if($laptops->count())
    <div class="grid3">@foreach($laptops as $l) @include('partials.kartu-laptop', ['l' => $l, 'tetap' => true]) @endforeach</div>
  @else
    <div class="kosong2"><i class="bi bi-search"></i><b>Tidak ada laptop yang sesuai</b><span>Coba ubah kategori atau ketersediaan.</span><a class="btn ghost" href="{{ route('katalog') }}">Reset filter</a></div>
  @endif
  <div class="bantuan" style="margin:56px 0 0"><div><b>Tidak ada laptop yang sesuai kebutuhanmu?</b><span>Konsultasikan spesifikasi custom, sewa puluhan unit untuk event kantor, atau durasi sewa bulanan langsung via WhatsApp.</span></div><a class="btn" href="https://wa.me/{{ config('rentlaptop.wa') }}" target="_blank" rel="noopener"><i class="bi bi-arrow-right"></i> Chat Admin</a></div>
</div></section>
@endsection
