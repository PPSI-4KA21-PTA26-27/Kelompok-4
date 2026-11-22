@extends('layouts.app')
@section('title', 'Informasi Sewa – rentlaptop.id')
@php $rp = fn ($v) => 'Rp'.number_format($v, 0, ',', '.'); @endphp
@section('content')
<section class="page"><div class="wrap">
  <div class="crumb">Informasi Sewa</div>
  <h1>Sewa dengan jelas, dari awal.</h1>
  <p class="lead">Kenali alur pengajuan, durasi, dan ketentuannya sebelum memilih laptop.</p>

  <div class="langkah tall">
    @foreach([
      ['Pilih Laptop Favoritmu','Pilih laptop sesuai kebutuhan dan periksa ketersediaannya.'],
      ['Tentukan Waktu Sewa','Tentukan tanggal mulai dan durasi penyewaan laptop.'],
      ['Isi Formulir Pemesanan','Lengkapi data diri dan informasi yang diperlukan untuk pemesanan.'],
      ['Konfirmasi Pemesanan dan Pengiriman','Hubungi admin melalui WhatsApp untuk konfirmasi pesanan dan pengaturan pengiriman.'],
      ['Lakukan Pembayaran dan Kembalikan Laptop','Selesaikan pembayaran sesuai arahan admin, gunakan laptop, lalu kembalikan tepat waktu.'],
    ] as $i => [$j, $d])<div>{{ sprintf('%02d', $i + 1) }}. <span>{{ $j }}</span><small>{{ $d }}</small></div>@endforeach
  </div>

  <div class="notice"><i class="bi bi-info-circle"></i><div><b>Pengajuan bukan konfirmasi sewa</b><span>Setelah dikirim, status awal adalah Menunggu Konfirmasi. Sewa dan pembayaran hanya disepakati melalui admin, bukan melalui checkout online.</span></div></div>

  <div class="two">
    <div class="box tarif">
      <h3>Durasi &amp; tarif</h3><p>Minimum sewa 1 hari. Tarif harian berlaku per unit.</p>
      @foreach($grup as $g)
      <div class="tr"><span>{{ $g['label'] }}</span><div class="tp"><b>{{ $rp($g['tarif']['t12']) }} / hari</b><small>Mingguan {{ $rp($g['tarif']['t7']) }} / hari · Bulanan {{ $rp($g['tarif']['t30']) }} / hari</small></div></div>
      @endforeach
      <div class="notice ok"><i class="bi bi-check-circle"></i><div><b>Tidak ada deposit</b><span>DP ongkir hanya berlaku jika menggunakan pengiriman, bukan deposit sewa.</span></div></div>
    </div>
    <div class="ket">
      <h2>Hal yang perlu kamu ketahui</h2>
      <div class="item"><h4>Verifikasi penyewa &amp; pembayaran</h4><p>Kelayakan penyewa, persyaratan identitas, cara pembayaran, dan jaminan dibahas serta diperiksa manual oleh admin.</p></div>
      <div class="item"><h4>Pengiriman &amp; pengambilan</h4><p>Pilihan pengiriman atau pengambilan, alamat tujuan, dan biaya disepakati dengan admin. Tidak ada perhitungan ongkir otomatis.</p></div>
      <div class="item"><h4>Keterlambatan pengembalian</h4><p>Hubungi admin jika butuh tambahan waktu. Besaran denda keterlambatan dikonfirmasi ke admin; perubahan masa sewa perlu persetujuan.</p></div>
    </div>
  </div>

  <h2>Saat rencana berubah</h2>
  <div class="dua">
    <div class="box"><h3>Pembatalan tanpa biaya pembatalan</h3><i class="bi bi-calendar-x"></i>
      <p>Sampaikan alasan kepada admin. Pembatalan dicatat tanpa menghapus riwayat transaksi.</p><hr>
      <b>Bagaimana dengan DP ongkir?</b>
      <p>• Sebelum keberangkatan: dikembalikan.<br>• Unit sudah sampai lokasi: hangus.<br>• Kondisi lainnya: konfirmasi ke admin.</p></div>
    <div class="box"><h3>Kerusakan, kehilangan &amp; perubahan</h3><i class="bi bi-chat-square-text"></i>
      <p>Segera hubungi admin jika terjadi kerusakan atau kehilangan. Pemeriksaan, tanggung jawab, dan penyelesaian ditangani manual sesuai kesepakatan.</p><hr>
      <p>Perpanjangan tidak otomatis. Admin mengecek benturan jadwal sebelum mengubah tanggal sewa.</p></div>
  </div>

  <div class="bantuan" style="margin:0"><div><b>Sudah siap memilih laptop?</b><span>Lihat katalog atau tanyakan kebutuhanmu kepada admin.</span></div><a class="btn" href="{{ route('katalog') }}"><i class="bi bi-arrow-right"></i> Buka katalog</a></div>
</div></section>
@endsection
