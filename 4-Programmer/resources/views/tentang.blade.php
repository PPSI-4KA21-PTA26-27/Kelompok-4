@extends('layouts.app')
@section('title', 'Tentang Kami & Kontak – rentlaptop.id')
@php $wa = config('rentlaptop.wa'); @endphp
@section('content')
<section class="page"><div class="wrap">
  <div class="crumb">Tentang Kami &amp; Kontak</div>
  <h1>Sewa Laptop Lebih Mudah, Produktivitas Tanpa Batas!</h1>
  <p class="lead">Kenali rentlaptop.id dan hubungi admin untuk merencanakan kebutuhan sewamu.</p>

  <div class="profil">
    <div class="cerita">
      <span class="eyebrow">TENTANG RENTLAPTOP.ID</span>
      <h3>Akses laptop, sesuai kebutuhanmu.</h3>
      <p>rentlaptop.id adalah layanan penyewaan laptop kategori Reguler dan Gaming. Katalog membantu kamu mengenali pilihan unit sebelum mengajukan kebutuhan sewa.</p>
      <p>Setiap pengajuan dikelola langsung oleh Admin. Jadwal, kelayakan penyewa, pembayaran, dan pengiriman dikonfirmasi secara personal melalui WhatsApp.</p>
      <p style="font-weight:500;color:#202126;font-size:13px">Sederhana. Pilih unit, isi data, ajukan, Selesai.</p>
    </div>
    <div class="vis"><img src="{{ asset('images/tentang.jpg') }}" alt="Laptop rentlaptop.id" onerror="this.onerror=null;this.src='{{ asset('images/laptop-placeholder.png') }}'"></div>
  </div>

  <div class="kontak2">
    <div class="box">
      <h3>Hubungi admin</h3>
      <div class="admin"><span class="ic"><i class="bi bi-chat"></i></span><div><b>{{ config('rentlaptop.telp') }}</b><small>Admin rentlaptop.id</small></div></div>
      <hr style="border:0;border-top:1px solid var(--line);width:100%;margin:0">
      <p style="font-weight:500;color:#202126;font-size:14px">{{ config('rentlaptop.email') }}</p>
      <p style="font-size:12px">Detail lokasi dan waktu layanan dikonfirmasi langsung bersama admin.</p>
      <a class="btn full" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo Admin rentlaptop.id, saya ingin bertanya tentang sewa laptop.') }}" target="_blank" rel="noopener"><i class="bi bi-chat"></i> WhatsApp admin</a>
    </div>
    <div class="tips">
      <h2>Supaya obrolannya lebih mudah</h2>
      <div class="tip"><i class="bi bi-laptop"></i><div><b>Sebutkan model pilihan</b><span>Gunakan nama model atau kode unit dari katalog.</span></div></div>
      <div class="tip"><i class="bi bi-calendar3"></i><div><b>Siapkan rencana tanggal</b><span>Tuliskan tanggal mulai dan perkiraan lama sewa.</span></div></div>
      <div class="tip"><i class="bi bi-truck"></i><div><b>Ceritakan kebutuhanmu</b><span>Sampaikan pemakaian dan kebutuhan pengiriman, bila ada.</span></div></div>
    </div>
  </div>
</div></section>
@endsection
