@extends('layouts.admin')
@section('title', $b->no_pemesanan)
@php
  $kelas = ['Menunggu Konfirmasi' => 'm', 'Dikonfirmasi' => 'k', 'Sedang Disewa' => '', 'Selesai' => 's', 'Dibatalkan' => 'b'];
  $rp = fn ($v) => 'Rp'.number_format($v, 0, ',', '.');
  $tgl = fn ($d) => \Illuminate\Support\Carbon::parse($d)->translatedFormat('j F Y');
  $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $b->penyewa->telepon));
  $mulaiBaru = old('mulai', request('mulai', $b->tanggal_mulai->toDateString()));
  $akhirBaru = old('akhir', request('akhir', $b->tanggal_selesai->toDateString()));
  $durBaru = max(0, \Illuminate\Support\Carbon::parse($mulaiBaru)->diffInDays(\Illuminate\Support\Carbon::parse($akhirBaru), false));
@endphp
@section('content')
<div class="crumb">ADMIN / PEMESANAN</div>
<div class="tt"><div><a href="{{ route('admin.pemesanan') }}" style="font-size:11px;color:var(--mut)">← Daftar pemesanan</a><h1>{{ $b->no_pemesanan }}</h1><p>Diajukan {{ $b->created_at->translatedFormat('j F Y · H.i') }}</p></div><span class="ch {{ $kelas[$b->status] }}">{{ $b->status }}</span></div>
@if($errors->has('status'))<div class="er2" role="alert">{{ $errors->first('status') }}</div>@endif
@if($b->diarsipkan_at)<div class="nt wr"><i class="bi bi-archive"></i><div><b>Pemesanan ini diarsipkan</b><span>Disembunyikan dari daftar aktif sejak {{ $b->diarsipkan_at->translatedFormat('j F Y · H.i') }}. Data dan riwayat tetap tersimpan; gunakan tombol Pulihkan untuk mengembalikannya.</span></div></div>@endif

<div class="dt">
 <div class="col">
  <div class="bx"><h3>Data penyewa · privat</h3><p style="font-size:11px">Informasi hanya untuk pemeriksaan pengajuan dan kebutuhan admin.</p>
    <div class="rn"><div><small>Nama lengkap</small><b>{{ $b->penyewa->nama }}</b></div><div><small>Nomor telepon</small><b>{{ $b->penyewa->telepon }}</b></div></div>
    <div class="rn"><div><small>Kontak keluarga</small><b>{{ $b->penyewa->kontak_keluarga }}</b></div><div><small>Instagram</small><b>{{ $b->penyewa->instagram ?: '-' }}</b></div></div>
    <div><small style="font-size:11px;color:var(--mut)">LinkedIn</small><br><b style="font-weight:500">{{ $b->penyewa->linkedin ?: '-' }}</b></div>
    <hr style="border:0;border-top:1px solid var(--ln);width:100%;margin:0">
    <div><small style="font-size:11px;color:var(--mut)">Alamat rumah</small><br><b style="font-weight:500">{{ $b->penyewa->alamat_rumah }}</b></div>
    <div><small style="font-size:11px;color:var(--mut)">Alamat kantor</small><br><b style="font-weight:500">{{ $b->penyewa->alamat_kantor ?: '-' }}</b></div>
    <div><small style="font-size:11px;color:var(--mut)">Alasan sewa</small><br><b style="font-weight:500">{{ $b->alasan }}</b></div>
  </div>

  <div class="bx"><h3>Laptop &amp; masa sewa</h3>
    <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap"><img src="{{ $b->laptop->foto_url }}" alt="" style="width:190px;height:126px;object-fit:cover;border-radius:8px;background:var(--soft)">
      <div><div style="font-size:19px;font-weight:600">{{ $b->laptop->tipe }}</div><p>{{ $b->laptop->kode }} · {{ $b->laptop->kategori->nama }} · 1 unit</p><span class="ch {{ $b->laptop->status === 'Tersedia' ? 's' : '' }}" style="margin-top:8px">{{ $b->laptop->status }}</span></div></div>
    <hr style="border:0;border-top:1px solid var(--ln);width:100%;margin:0">
    <div class="rn"><div><small>Tanggal mulai</small><b>{{ $tgl($b->tanggal_mulai) }}</b></div><div><small>Tanggal selesai</small><b>{{ $tgl($b->tanggal_selesai) }}</b></div><div><small>Durasi</small><b>{{ $b->durasi }} hari</b></div></div>
    <div class="rn"><div><small>Tarif 1–2 hari</small><b>{{ $rp($b->laptop->harga_harian) }}</b></div><div><small>Estimasi sewa</small><b>{{ $rp($b->estimasi) }}</b></div></div>
    <p style="font-size:11px">Estimasi sewa belum termasuk ongkir. Pembayaran dan pengiriman diverifikasi manual.</p>
  </div>

  @if($ubah)
  <form class="bx" id="masa-sewa" method="get" action="{{ route('admin.pemesanan.show', $b) }}#masa-sewa" style="gap:20px">
    <h3>Ubah Masa Sewa</h3><div><span class="ch b">Panel perubahan · sewa aktif</span></div>
    <input type="hidden" name="ubah" value="1">
    <div class="rn"><div><small>Mulai saat ini</small><b>{{ $tgl($b->tanggal_mulai) }}</b></div><div><small>Akhir saat ini</small><b>{{ $tgl($b->tanggal_selesai) }}</b></div><div><small>Durasi saat ini</small><b>{{ $b->durasi }} hari</b></div></div>
    <hr style="border:0;border-top:1px solid var(--ln);width:100%;margin:0">
    <div class="g2"><div><label class="f">Tanggal mulai baru</label><input class="in" type="date" name="mulai" value="{{ $mulaiBaru }}"></div><div><label class="f">Tanggal akhir baru</label><input class="in" type="date" name="akhir" value="{{ $akhirBaru }}"></div></div>
    <div class="rn"><div><small>Durasi baru</small><b>{{ $durBaru }} hari</b></div><div><small>Estimasi sewa baru</small><b>{{ $rp(\App\Services\HitungSewa::total($b->laptop->tarif, max(1, $durBaru))) }}</b></div></div>
    <div><button class="ab s" style="height:36px">Hitung &amp; cek jadwal</button></div>
    @if($konflik)<div class="nt" style="background:var(--rose)"><i class="bi bi-info-circle" style="color:var(--r)"></i><div><b>Benturan jadwal: {{ $tgl($konflik->tanggal_mulai) }} – {{ $tgl($konflik->tanggal_selesai) }}</b><span>Unit {{ $b->laptop->kode }} sudah {{ $konflik->status }} untuk {{ $konflik->penyewa->nama }} ({{ $konflik->no_pemesanan }}). Pilih tanggal akhir lain atau selesaikan benturan bersama penyewa sebelum menyimpan.</span></div></div>@endif
  </form>
  <form class="bx" method="post" action="{{ route('admin.pemesanan.masa', $b) }}" style="margin-top:-4px">@csrf
    <input type="hidden" name="mulai" value="{{ $mulaiBaru }}"><input type="hidden" name="akhir" value="{{ $akhirBaru }}">
    <div><label class="f">Alasan perubahan</label><textarea class="in" name="alasan" rows="3" placeholder="Mis. penyewa meminta tambahan waktu">{{ old('alasan') }}</textarea>@error('alasan')<div class="er">{{ $message }}</div>@enderror @error('akhir')<div class="er">{{ $message }}</div>@enderror</div>
    <p style="font-size:11px">Tanggal akhir tidak boleh sebelum tanggal mulai. Setiap perubahan menyimpan nilai lama, nilai baru, alasan, dan waktu perubahan.</p>
    <div class="fm"><button class="ab p" @if($konflik || $durBaru < 1) disabled style="opacity:.5" @endif>Simpan perubahan</button><a class="ab" href="{{ route('admin.pemesanan.show', $b) }}">Batal mengubah</a></div>
  </form>
  @endif

  @if($batal)
  <form class="bx red" id="batal" method="post" action="{{ route('admin.pemesanan.batal', $b) }}">@csrf
    <h3>Batalkan pemesanan ini?</h3><p style="color:var(--r);font-size:11px">PANEL KONFIRMASI · SAAT TINDAKAN PEMBATALAN DIPILIH</p>
    <p style="font-size:13px">Status akan menjadi Dibatalkan. Transaksi tidak dihapus; seluruh data dan riwayat tetap tersimpan. Tidak ada biaya pembatalan.</p>
    <div><label class="f">Alasan pembatalan</label><textarea class="in g" name="alasan" rows="3" placeholder="Tuliskan alasan sebelum mengonfirmasi" required>{{ old('alasan') }}</textarea>@error('alasan')<div class="er">{{ $message }}</div>@enderror</div>
    <div><label class="f">Catatan DP ongkir</label><textarea class="in" name="catatan_dp" rows="3">{{ old('catatan_dp') }}</textarea></div>
    <div class="nt wr"><i class="bi bi-info-circle"></i><div><b>Ketentuan DP ongkir</b><span>Hanya untuk pengiriman: dikembalikan jika batal sebelum keberangkatan; hangus jika unit sudah sampai lokasi. Kondisi lainnya dikonfirmasi admin.</span></div></div>
    <div class="fm"><button class="ab p">Ya, batalkan pemesanan</button><a class="ab" href="{{ route('admin.pemesanan.show', $b) }}">Kembali</a></div>
    <p style="font-size:11px">Pemesanan berstatus Selesai tidak dapat dibatalkan. Alasan pembatalan wajib diisi.</p>
  </form>
  @endif
 </div>

 <div class="col">
  <div class="bx"><h3>Kelola status</h3>
    <form method="post" action="{{ route('admin.pemesanan.status', $b) }}" style="display:flex;flex-direction:column;gap:20px">@csrf
      <div><label class="f">Status pemesanan</label><select class="sel" name="status" @disabled(in_array($b->status, ['Selesai', 'Dibatalkan']))>@foreach($statuses as $s)<option @selected($b->status === $s)>{{ $s }}</option>@endforeach</select></div>
      <button class="ab p w" @disabled(in_array($b->status, ['Selesai', 'Dibatalkan'])) style="{{ in_array($b->status, ['Selesai', 'Dibatalkan']) ? 'opacity:.5' : '' }}">Simpan status</button></form>
    <hr style="border:0;border-top:1px solid var(--ln);width:100%;margin:0"><p style="font-size:11px">Alur status</p>
    <div class="flow">@foreach($statuses as $s)<span class="ch {{ $kelas[$s] }}">{{ $s }}</span>@endforeach</div>
    <div class="nt"><i class="bi bi-info-circle"></i><div><b>Saat diselesaikan</b><span>Unit kembali Tersedia setelah sewa Selesai. Pemesanan Selesai tidak dapat dibatalkan.</span></div></div>
    <a class="ab w" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"><i class="bi bi-chat"></i> WhatsApp penyewa</a>
    <a class="ab w {{ $b->status === 'Sedang Disewa' ? '' : 'd' }}" href="{{ route('admin.pemesanan.show', [$b, 'ubah' => 1]) }}#masa-sewa">Ubah Masa Sewa</a>
    <a class="ab w {{ in_array($b->status, ['Selesai', 'Dibatalkan']) ? 'd' : '' }}" href="{{ route('admin.pemesanan.show', [$b, 'batal' => 1]) }}#batal">Batalkan pemesanan</a>
    @if($b->diarsipkan_at)
      <form method="post" action="{{ route('admin.pemesanan.pulihkan', $b) }}">@csrf<button class="ab w"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan dari arsip</button></form>
    @elseif(in_array($b->status, ['Selesai', 'Dibatalkan']))
      <form method="post" action="{{ route('admin.pemesanan.arsip', $b) }}" onsubmit="return confirm('Arsipkan pemesanan ini? Data tidak dihapus dan bisa dipulihkan dari tab Arsip.')">@csrf<button class="ab w"><i class="bi bi-archive"></i> Arsipkan pemesanan</button></form>
    @else
      <p style="font-size:11px;color:var(--mut);margin:0">Pemesanan baru bisa diarsipkan setelah berstatus Selesai atau Dibatalkan.</p>
    @endif
  </div>
  <form class="bx" method="post" action="{{ route('admin.pemesanan.catatan', $b) }}">@csrf<h3>Catatan admin</h3>
    <div><label class="f">Verifikasi &amp; pembayaran manual</label><textarea class="in" name="catatan_pembayaran" rows="3">{{ old('catatan_pembayaran', $b->catatan_pembayaran) }}</textarea></div>
    <div><label class="f">Pengiriman / DP ongkir</label><textarea class="in" name="catatan_pengiriman" rows="3">{{ old('catatan_pengiriman', $b->catatan_pengiriman) }}</textarea></div>
    <button class="ab w">Simpan catatan</button></form>
  <div class="bx"><h3>Riwayat pemesanan</h3><p style="font-size:11px">Riwayat tidak dihapus saat pembatalan.</p>
    @forelse($b->riwayat as $r)
    <div class="rh"><div class="tm">{{ $r->created_at->translatedFormat('j M Y · H.i') }}</div><b>{{ in_array($r->jenis, ['Status', 'Arsip']) ? $r->nilai_baru : ($r->jenis === 'Masa Sewa' ? 'Masa sewa diubah' : 'Pengajuan masuk') }}</b>
      <p>{!! nl2br(e($r->keterangan ?: ($r->jenis === 'Pengajuan' ? 'Menunggu Konfirmasi. Jadwal awal '.$tgl($b->tanggal_mulai).', durasi '.$b->durasi.' hari.' : ($r->nilai_lama.' → '.$r->nilai_baru)))) !!}</p></div>
    @empty<p>Belum ada riwayat.</p>@endforelse
  </div>
 </div>
</div>
@endsection
