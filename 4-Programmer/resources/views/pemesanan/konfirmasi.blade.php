@extends('layouts.app')
@section('title', 'Konfirmasi pengajuan – rentlaptop.id')
@section('content')
@php $depan = explode(' ', trim($b->penyewa->nama))[0]; $rp = fn ($v) => 'Rp'.number_format($v, 0, ',', '.'); @endphp
<section class="knf"><div class="kwrap">
  <span class="kok"><i class="bi bi-check-lg"></i></span>
  <h1>Konfirmasi Pengajuan</h1>
  <p class="ksub">Terima kasih, {{ $depan }}. Lanjutkan ke WhatsApp agar admin dapat memeriksa data dan jadwal sewamu.</p>
  <span class="kstatus">{{ $b->status }}</span>
  <div class="kwarn"><i class="bi bi-info-circle"></i><div><b>Ajukan konfirmasi agar penyewaan dapat diproses</b><span>Unit dan jadwal baru dipastikan setelah admin memverifikasi pengajuan. Belum ada pembayaran yang dilakukan melalui website.</span></div></div>

  <div class="kcard">
    <h2>Ringkasan {{ $b->no_pemesanan }}</h2>
    <div class="kunit"><img src="{{ $b->laptop->foto_url }}" alt=""><div><b>{{ $b->laptop->tipe }}</b><span>{{ $b->laptop->kode }} · {{ $b->laptop->kategori->nama }} · 1 unit</span></div></div>
    <hr>
    <div class="kgrid">
      <div><small>Nama</small><b>{{ $b->penyewa->nama }}</b></div>
      <div><small>Tanggal mulai</small><b>{{ $tgl($b->tanggal_mulai) }}</b></div>
      <div><small>Durasi / rencana kembali</small><b>{{ $b->durasi }} hari / {{ $tgl($b->tanggal_selesai) }}</b></div>
      <div><small>Estimasi sewa</small><b>{{ $rp($b->estimasi) }}</b></div>
    </div>
    <small class="kdiaj">Diajukan {{ $tgl($b->created_at) }} · {{ $b->created_at->format('H.i') }}</small>
  </div>

  <div class="kcard">
    <h2>WhatsApp tidak terbuka?</h2>
    <p class="khint">Apabila WhatsApp tidak bisa terbuka, salin ringkasan di bawah dan kirimkan melalui WhatsApp admin ({{ config('rentlaptop.telp') }}).</p>
    <div class="kpesan" id="pesan">{!! nl2br(e($pesan)) !!}</div>
    <div class="kaksi">
      <button type="button" class="btn ghost" id="salin" data-t="{{ $pesan }}"><i class="bi bi-copy"></i> Salin ringkasan</button>
      <a class="btn ghost plain" href="{{ route('katalog') }}">Kembali ke katalog</a>
    </div>
    <a class="btn full" href="https://wa.me/{{ config('rentlaptop.wa') }}?text={{ rawurlencode($pesan) }}" target="_blank" rel="noopener"><i class="bi bi-chat-dots"></i> Lanjut ke WhatsApp</a>
  </div>
</div></section>
<script>
document.getElementById('salin').addEventListener('click',function(){var b=this,t=b.dataset.t,done=function(){b.innerHTML='<i class="bi bi-check2"></i> Tersalin'};
 if(navigator.clipboard){navigator.clipboard.writeText(t).then(done,fb)}else fb();
 function fb(){var r=document.createRange();r.selectNodeContents(document.getElementById('pesan'));var s=getSelection();s.removeAllRanges();s.addRange(r);try{document.execCommand('copy');done()}catch(e){}}});
</script>
@endsection
