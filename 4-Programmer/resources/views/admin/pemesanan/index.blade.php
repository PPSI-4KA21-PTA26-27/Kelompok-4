@extends('layouts.admin')
@section('title', 'Daftar pemesanan')
@php
  $kelas = ['Menunggu Konfirmasi' => 'm', 'Dikonfirmasi' => 'k', 'Sedang Disewa' => '', 'Selesai' => 's', 'Dibatalkan' => 'b'];
  $f = request()->only('q', 'status', 'dari', 'sampai', 'arsip');
  $bln = fn ($d) => $d->translatedFormat('j M Y');
@endphp
@section('content')
<div class="crumb">ADMIN / PEMESANAN</div>
<div class="tt"><div><h1>Daftar pemesanan</h1><p>Tinjau pengajuan dan kelola status sewa dalam satu daftar.</p></div>
  <a class="ab" href="{{ route('admin.pemesanan.export', $f) }}"><i class="bi bi-download"></i> Ekspor Excel</a></div>
<div class="stat">
  <div class="pn"><div class="l">Total pengajuan</div><div class="v">{{ $total }}</div></div>
  <div class="pn"><div class="l">Menunggu Konfirmasi</div><div class="v">{{ $hitung['Menunggu Konfirmasi'] ?? 0 }}</div></div>
  <div class="pn"><div class="l">Sedang Disewa</div><div class="v">{{ $hitung['Sedang Disewa'] ?? 0 }}</div></div>
  <div class="pn"><div class="l">Dikonfirmasi</div><div class="v">{{ $hitung['Dikonfirmasi'] ?? 0 }}</div></div>
</div>
<div class="pill"><a class="{{ request('arsip') ? '' : 'on' }}" href="{{ route('admin.pemesanan') }}">Daftar aktif</a><a class="{{ request('arsip') ? 'on' : '' }}" href="{{ route('admin.pemesanan', ['arsip' => 1]) }}">Arsip ({{ $arsipCount }})</a></div>
<form class="pn fl" method="get">@if(request('arsip'))<input type="hidden" name="arsip" value="1">@endif
  <div class="grow"><label class="f" for="q">Pencarian</label><input class="in g" id="q" name="q" value="{{ request('q') }}" placeholder="Nomor pemesanan atau nama…"></div>
  <div style="width:230px"><label class="f" for="st">Status</label><select class="sel" id="st" name="status" onchange="this.form.submit()"><option value="">Semua status</option>@foreach($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
  <div><label class="f">Tanggal pengajuan</label><div style="display:flex;gap:8px"><input class="in" type="date" name="dari" value="{{ request('dari') }}" aria-label="Dari tanggal" onchange="this.form.submit()"><input class="in" type="date" name="sampai" value="{{ request('sampai') }}" aria-label="Sampai tanggal" onchange="this.form.submit()"></div></div>
  <div style="padding-top:26px"><a class="ab" href="{{ route('admin.pemesanan', request('arsip') ? ['arsip' => 1] : []) }}">Reset</a></div>
</form>
@if($p->count())
<div class="tb"><div class="tw">
  <div class="th"><span class="c1">Pemesanan</span><span class="c2">Penyewa / unit</span><span class="c3">Masa sewa</span><span class="c4">Status</span><span class="c5"></span></div>
  @foreach($p as $b)
  <a class="tr" href="{{ route('admin.pemesanan.show', $b) }}" style="display:flex">
    <div class="c1"><b>{{ $b->no_pemesanan }}</b><small>{{ $b->created_at->translatedFormat('j M Y · H.i') }}</small></div>
    <div class="c2"><span class="md">{{ $b->penyewa->nama }}</span><small>{{ $b->laptop->tipe }} · {{ $b->laptop->kode }}</small></div>
    <div class="c3"><span style="font-size:12px">{{ $bln($b->tanggal_mulai) }} – {{ $bln($b->tanggal_selesai) }}</span><small>{{ $b->durasi }} hari</small></div>
    <div class="c4"><span class="ch {{ $kelas[$b->status] }}">{{ $b->status }}</span></div>
    <span class="c5 lk">Detail →</span>
  </a>@endforeach
</div>
<div class="pager"><span>Menampilkan {{ $p->firstItem() }}–{{ $p->lastItem() }} dari {{ $p->total() }} pemesanan</span>
  <div><a class="pg {{ $p->onFirstPage() ? 'dis' : '' }}" href="{{ $p->previousPageUrl() ?: '#' }}">Sebelumnya</a>
  @foreach(range(1, $p->lastPage()) as $n)<a class="pg {{ $n === $p->currentPage() ? 'on' : '' }}" href="{{ $p->url($n) }}">{{ $n }}</a>@endforeach
  <a class="pg {{ $p->hasMorePages() ? '' : 'dis' }}" href="{{ $p->nextPageUrl() ?: '#' }}">Berikutnya</a></div></div></div>
@else
<div class="bx" style="max-width:560px"><h3>Belum ada pemesanan</h3><p>Pengajuan yang masuk akan ditampilkan di sini.</p><div><a class="ab" href="{{ route('admin.pemesanan') }}">Reset filter</a></div></div>
@endif
<div class="nt"><i class="bi bi-info-circle"></i><div><b>Jadwal terkonfirmasi tetap memblokir tanggal</b><span>Dikonfirmasi memblokir jadwal yang tumpang tindih, tetapi unit belum tentu sedang dipakai hari ini. Saat sewa aktif, unit menjadi Sedang Disewa; setelah Selesai, unit kembali Tersedia.</span></div></div>
<div class="bx"><h3>Ekspor data pemesanan (.xlsx)</h3><p>File mencakup nomor &amp; tanggal pengajuan, seluruh data penyewa (termasuk kontak keluarga, sosial, alamat rumah/kantor), unit, tanggal mulai/akhir, durasi, alasan sewa, status, dan catatan. Data sensitif hanya untuk kebutuhan admin.</p><p style="font-size:11px">Cakupan ekspor mengikuti filter yang dipilih.</p></div>
@endsection
