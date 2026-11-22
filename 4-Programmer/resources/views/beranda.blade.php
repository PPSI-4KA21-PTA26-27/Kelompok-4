@extends('layouts.app')
@section('content')
<section class="hero"><div class="wrap">
  <span class="chip">LAPTOP UNTUK KEBUTUHANMU</span>
  <h1>Kerja lancar.<br>Sewa laptop<br>tanpa ribet.</h1>
  <p>Dari tugas harian hingga pekerjaan kreatif, pilih laptop yang tepat untuk waktu yang kamu butuhkan.</p>
  <div class="row"><a class="btn" href="{{ route('katalog') }}"><i class="bi bi-arrow-right"></i> Jelajahi Katalog</a><a class="btn ghost" href="{{ route('informasi') }}">Cara sewa</a></div>
  <small><b>Mulai Rp150.000 / hari · Minimum sewa 1 hari</b></small>
  <div class="prinsip">
    <div><i class="bi bi-calendar3"></i><span><b>Durasi sesuai kebutuhan</b>Harian, mingguan, atau bulanan</span></div>
    <div><i class="bi bi-shield-check"></i><span><b>Request Software</b>Request Software dibahas bersama admin</span></div>
    <div><i class="bi bi-chat-square-text"></i><span><b>Konfirmasi langsung</b>Pengajuan dilanjutkan via WhatsApp</span></div>
  </div>
</div></section>

<section class="sec"><div class="wrap stack">
  <div class="top"><span class="eyebrow">Temukan perangkatmu</span><a href="{{ route('katalog') }}">Lihat Semua Laptop <i class="bi bi-arrow-up-right"></i></a></div>
  <div class="grid3" style="margin-top:16px">@forelse($laptops as $l) @include('partials.kartu-laptop', ['l' => $l]) @empty <p>Belum ada unit yang tersedia.</p> @endforelse</div>
</div></section>

<section class="sec" id="cara-sewa"><div class="wrap stack">
  <div class="top"><span class="eyebrow">Cara sewa</span><a href="{{ route('informasi') }}">Lihat Detail Sewa <i class="bi bi-arrow-up-right"></i></a></div>
  <div class="langkah">
    @foreach([
      ['Pilih Laptop Favoritmu', 'Pilih laptop sesuai kebutuhan dan periksa ketersediaannya.'],
      ['Tentukan Waktu Sewa', 'Tentukan tanggal mulai dan durasi penyewaan laptop.'],
      ['Isi Formulir Pemesanan', 'Lengkapi data diri dan informasi yang diperlukan untuk pemesanan.'],
      ['Konfirmasi Pemesanan dan Pengiriman', 'Hubungi admin melalui WhatsApp untuk konfirmasi pesanan dan pengaturan pengiriman.'],
      ['Lakukan Pembayaran dan Kembalikan Laptop', 'Selesaikan pembayaran sesuai arahan admin, gunakan laptop, lalu kembalikan tepat waktu.'],
    ] as $i => [$s, $ds])
      <div>{{ sprintf('%02d', $i + 1) }}. <span>{{ $s }}</span><small class="desc">{{ $ds }}</small></div>
    @endforeach
  </div>
</div></section>

<section class="sec fitur-sec" style="border-top:1px solid rgba(226,232,240,.6)"><div class="wrap">
  <div class="center"><span class="badge">Keunggulan kami</span><h2>Kenapa Harus Sewa di rentLaptop.id?</h2>
    <p style="color:var(--mut);max-width:672px;margin:0 auto 40px">Solusi terpercaya kebutuhan laptop personal, event, hingga operasional korporat dengan fleksibilitas penuh.</p></div>
  <div class="fitur">
    <div><i class="bi bi-cash-coin"></i><h3>Harga Terjangkau</h3><p>Tarif kompetitif tanpa biaya tersembunyi, hemat untuk kebutuhan harian, tugas kampus, hingga bulanan.</p></div>
    <div><i class="bi bi-laptop"></i><h3>Pilihan Laptop Beragam</h3><p>Tersedia berbagai spesifikasi mulai dari laptop kantor harian hingga laptop khusus rendering &amp; gaming berat.</p></div>
    <div><i class="bi bi-calendar-check"></i><h3>Durasi Sewa Fleksibel</h3><p>Pilih durasi harian, mingguan, atau bulanan yang dapat disesuaikan fleksibel dengan jadwal proyek Anda.</p></div>
    <div><i class="bi bi-lightning-charge"></i><h3>Pemesanan Praktis</h3><p>Cukup pilih unit, kirim dokumen verifikasi via WhatsApp, unit langsung diantar ke lokasi Anda.</p></div>
  </div>
</div></section>

<section class="ulasan-sec">
  <div class="wrap"><div class="center"><span class="badge">ULASAN KLIEN</span><h2>Apa Kata Mereka?</h2>
    <p style="color:var(--mut);max-width:672px;margin:0 auto 24px">Foto dan cerita pelanggan rentlaptop.id. Sudah pernah menyewa? Bagikan pengalamanmu.</p></div></div>
  <div class="testi"><div class="wrap" style="position:relative">
    <div class="roll" id="roll">@foreach(glob(public_path('images/testimoni/*.jpg')) as $f)<img src="{{ asset('images/testimoni/'.basename($f)) }}" alt="Testimoni pelanggan" loading="lazy">@endforeach</div>
  <button style="left:-8px" onclick="roll.scrollBy({left:-404,behavior:'smooth'})" aria-label="Geser ke kiri">‹</button>
  <button style="right:-8px" onclick="roll.scrollBy({left:404,behavior:'smooth'})" aria-label="Geser ke kanan">›</button>
  </div></div>
  <div class="wrap">
    @if($ulasan->count())<div class="ulasan-grid">@foreach($ulasan as $u) @include('partials.kartu-ulasan', ['u' => $u]) @endforeach</div>
    @else<p class="kosong">Belum ada ulasan tertulis. Jadilah yang pertama!</p>@endif
    <div class="ulasan-aksi"><a class="btn" href="{{ route('ulasan.create') }}"><i class="bi bi-pencil-square"></i> Tulis ulasan</a><a class="btn ghost" href="{{ route('ulasan.index') }}">Lihat semua ulasan</a></div>
  </div>
</section>

<section class="sec faq-sec"><div class="wrap">
  <div class="center faq-head"><span class="badge" style="background:#fef2f2;border:1px solid #fee2e2;color:#ef4444">FAQ</span><h2 style="font-weight:400">Pertanyaan Yang Sering Ditanyakan</h2><p style="color:#6b7280;margin:0">Temukan jawabannya sebelum menyewa</p></div>
  <div class="faq">
    @foreach([
      ['Berapa minimum durasi sewa?','Minimum sewa adalah 1 hari. Pilih durasi harian, mingguan, atau bulanan sesuai kebutuhanmu.'],
      ['Bagaimana cara memesan laptop?','Pilih unit laptop yang Anda butuhkan di katalog, tentukan durasi sewa, lalu isi formulir pemesanan online atau hubungi tim sales kami via WhatsApp untuk verifikasi cepat.'],
      ['Bisa sewa mingguan atau bulanan?','Ya, tentu saja. Kami menyediakan paket sewa fleksibel harian, mingguan, bulanan, hingga tahunan dengan penawaran harga spesial untuk durasi jangka panjang.'],
      ['Apakah laptop bisa diantar?','Bisa. Layanan pengantaran dan penjemputan unit tersedia langsung ke alamat rumah, kantor, atau lokasi acara Anda dengan kurir khusus kami.'],
      ['Bisa sewa untuk acara atau kantor?','Sangat bisa. Kami melayani kebutuhan rental laptop corporate dalam jumlah banyak (bulk order) untuk pelatihan, event, ujian, maupun operasional harian kantor dengan dukungan teknis on-site.'],
    ] as [$q, $a])<details open><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach
  </div>
  <div class="bantuan"><div><b>Sudah siap memilih laptop?</b><span>Lihat katalog atau tanyakan kebutuhanmu kepada admin.</span></div><a class="btn" href="{{ route('katalog') }}"><i class="bi bi-arrow-right"></i> Buka katalog</a></div>
</div></section>
@endsection
