@extends('layouts.admin')
@section('title', 'Data laptop')
@php $rp = fn ($v) => 'Rp'.number_format($v, 0, ',', '.'); $formMode = $edit ? 'edit' : ($tambah || $list->isEmpty() ? 'tambah' : null); @endphp
@section('content')
<div class="crumb">ADMIN / DATA LAPTOP</div>
<div class="tt"><div><h1>Data laptop</h1><p>Kelola unit, spesifikasi, foto, dan visibilitas katalog.</p></div>
  <a class="ab p" href="{{ route('admin.laptop', ['tambah' => 1]) }}#form"><i class="bi bi-plus-lg"></i> Tambah laptop</a></div>
<form class="fl" method="get">
  <div class="grow"><label class="f" for="q">Cari unit</label><input class="in g" id="q" name="q" value="{{ request('q') }}" placeholder="Cari model atau kode unit…"></div>
  <div style="width:230px"><label class="f" for="k">Kategori</label><select class="sel" id="k" name="kategori" onchange="this.form.submit()"><option value="">Semua kategori</option>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>@endforeach</select></div>
  <div style="width:230px"><label class="f" for="v">Visibilitas</label><select class="sel" id="v" name="visibilitas" onchange="this.form.submit()"><option value="">Semua unit</option><option value="aktif" @selected(request('visibilitas') === 'aktif')>Aktif</option><option value="nonaktif" @selected(request('visibilitas') === 'nonaktif')>Nonaktif</option></select></div>
</form>
<p style="margin:0;font-size:11px;color:var(--mut)">{{ $list->count() }} unit</p>
<div class="tb"><div class="tw">
  <div class="th"><span class="lt1">Unit / spesifikasi</span><span class="lt2">Kategori / tarif harian</span><span class="lt3">Ketersediaan</span><span class="lt4">Aktif</span><span class="lt3">Tindakan</span></div>
  @forelse($list as $l)
  <div class="tr {{ $edit && $edit->id === $l->id ? 'hl' : '' }}">
    <div class="th2 lt1"><img src="{{ $l->foto_url }}" alt="" loading="lazy"><div><b>{{ $l->tipe }}</b><small>{{ $l->kode }} · {{ $l->spesifikasi }}</small></div></div>
    <div class="lt2" style="font-size:12px">{{ $l->kategori->nama }}<br><span class="md">{{ $rp($l->harga_harian) }}</span></div>
    <div class="lt3"><span class="ch {{ $l->status === 'Tersedia' ? 's' : '' }}">{{ $l->status }}</span></div>
    <div class="lt4"><span class="ch {{ $l->aktif ? 's' : 'b' }}">{{ $l->aktif ? 'Aktif' : 'Nonaktif' }}</span></div>
    <div class="lt3" style="display:flex;gap:6px 14px;flex-wrap:wrap;font-size:11px"><a class="lk" href="{{ route('admin.laptop', ['edit' => $l->id]) }}#form">Edit</a>
      @if($l->aktif)<a class="lm" href="{{ route('admin.laptop', ['nonaktif' => $l->id]) }}#nonaktif">Nonaktifkan</a>
      @else<form method="post" action="{{ route('admin.laptop.toggle', $l) }}">@csrf<button class="lm">Aktifkan</button></form>@endif<a class="lm" style="color:var(--r)" href="{{ route('admin.laptop', ['hapus' => $l->id]) }}#hapus">Hapus</a></div>
  </div>
  @empty<div class="tr"><span>Belum ada unit yang sesuai.</span></div>@endforelse
</div></div>

<div class="two" id="form">
 <div class="col">
  @if($formMode)
  @php $v = fn ($f, $d = '') => old($f, $edit->$f ?? $d); @endphp
  <form class="bx" method="post" enctype="multipart/form-data" action="{{ $edit ? route('admin.laptop.update', $edit) : route('admin.laptop.store') }}">@csrf @if($edit) @method('PUT') @endif
    <h3>{{ $edit ? 'Edit unit · '.$edit->kode : 'Tambah unit baru' }}</h3>
    <div class="pill"><a class="{{ $edit ? 'on' : '' }}" href="{{ $edit ? '#' : route('admin.laptop', ['edit' => $list->first()?->id]) }}">Edit unit</a><a class="{{ $edit ? '' : 'on' }}" href="{{ route('admin.laptop', ['tambah' => 1]) }}">Tambah unit</a></div>
    <p>Gunakan formulir ini untuk menambah atau memperbarui unit.</p>
    <div class="g2">
      <div><label class="f">Model laptop</label><input class="in" name="tipe" value="{{ $v('tipe') }}">@error('tipe')<div class="er">{{ $message }}</div>@enderror</div>
      <div><label class="f">Kategori</label><select class="sel" name="kategori_id"><option value="">Pilih kategori</option>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected($v('kategori_id') == $k->id)>{{ $k->nama }}</option>@endforeach</select>@error('kategori_id')<div class="er">{{ $message }}</div>@enderror</div>
      <div><label class="f">Kode unit</label><input class="in" name="kode" value="{{ $v('kode', sprintf('LPT-%03d', $list->count() + 1)) }}">@error('kode')<div class="er">{{ $message }}</div>@enderror</div>
      <div><label class="f">Tarif 1–2 hari (Rp / hari)</label><input class="in" type="number" min="0" step="1000" name="tarif_1_2" value="{{ $v('tarif_1_2', 150000) }}"></div>
    </div>
    <div class="g2">
      <div><label class="f">Tarif ≥ 3 hari (Rp / hari)</label><input class="in" type="number" min="0" step="1000" name="tarif_3" value="{{ $v('tarif_3', 125000) }}"></div>
      <div><label class="f">Paket mingguan (Rp / 7 hari)</label><input class="in" type="number" min="0" step="1000" name="tarif_mingguan" value="{{ $v('tarif_mingguan', 700000) }}"></div>
      <div><label class="f">Tarif per hari, 7–29 hari (Rp)</label><input class="in" type="number" min="0" step="1000" name="tarif_7" value="{{ $v('tarif_7', 100000) }}"></div>
      <div><label class="f">Paket bulanan (Rp / 30 hari)</label><input class="in" type="number" min="0" step="1000" name="tarif_bulanan" value="{{ $v('tarif_bulanan', 2000000) }}"></div>
      <div><label class="f">Tarif per hari, ≥ 30 hari (Rp)</label><input class="in" type="number" min="0" step="1000" name="tarif_30" value="{{ $v('tarif_30', 67000) }}"></div>
    </div>
    @foreach(['tarif_1_2','tarif_3','tarif_7','tarif_30','tarif_mingguan','tarif_bulanan'] as $e)@error($e)<div class="er">{{ $message }}</div>@enderror @endforeach
    <p style="font-size:11px">Total sewa = jumlah hari × tarif per hari sesuai total durasi (1–2 hari, 3–6 hari, 7–29 hari, ≥ 30 hari). Tepat 7, 14, 21, 28 hari memakai paket mingguan × jumlah minggu; tepat 30 hari (dan kelipatannya) memakai paket bulanan. Isi dalam rupiah penuh.</p>
    <div class="g2">
      <div><label class="f">Prosesor</label><input class="in" name="prosesor" value="{{ $v('prosesor') }}"></div>
      <div><label class="f">Memori</label><input class="in" name="memori" value="{{ $v('memori') }}" placeholder="16 GB DDR4"></div>
      <div><label class="f">Penyimpanan</label><input class="in" name="penyimpanan" value="{{ $v('penyimpanan') }}" placeholder="SSD 512 GB"></div>
      <div><label class="f">Layar</label><input class="in" name="layar" value="{{ $v('layar') }}"></div>
      <div><label class="f">Grafis</label><input class="in" name="grafis" value="{{ $v('grafis') }}"></div>
      <div><label class="f">Sistem operasi</label><input class="in" name="sistem_operasi" value="{{ $v('sistem_operasi') }}"></div>
      <div class="full"><label class="f">Deskripsi unit</label><textarea class="in" name="deskripsi" rows="3">{{ $v('deskripsi') }}</textarea></div>
    </div>
    <div class="up"><i class="bi bi-image" style="font-size:28px"></i><b style="font-size:13px;font-weight:500">Tambah atau ganti foto laptop</b><span style="font-size:11px;color:var(--mut)">JPG / PNG, maksimal 2 MB</span><input type="file" name="foto" accept="image/jpeg,image/png">@error('foto')<div class="er">{{ $message }}</div>@enderror</div>
    <div><label class="f">Ketersediaan saat ini</label><select class="sel" name="status"><option @selected($v('status', 'Tersedia') === 'Tersedia')>Tersedia</option><option @selected($v('status') === 'Sedang Disewa')>Sedang Disewa</option></select></div>
    <div class="nt"><i class="bi bi-info-circle"></i><div><b>Perhatikan pemesanan terkait</b><span>Saat sewa aktif, unit menjadi Sedang Disewa; setelah Selesai, menjadi Tersedia. Status Dikonfirmasi tetap memblokir jadwal yang dipesan.</span></div></div>
    <label style="display:flex;gap:10px;align-items:center"><input type="checkbox" name="aktif" value="1" @checked($edit ? $edit->aktif : true)> Aktif — tampilkan unit di katalog publik</label>
    <div class="fm"><button class="ab p">{{ $edit ? 'Simpan perubahan' : 'Simpan unit' }}</button><a class="ab" href="{{ route('admin.laptop') }}">Batal</a></div>
  </form>
  @else
  <div class="bx"><h3>Pilih unit untuk diedit</h3><p>Klik Edit pada salah satu unit di tabel, atau pilih Tambah laptop.</p></div>
  @endif
 </div>
 <div class="col">
  @if($edit)<div class="bx"><h3>Foto saat ini</h3><img src="{{ $edit->foto_url }}" alt="{{ $edit->tipe }}" style="width:100%;height:220px;object-fit:cover;border-radius:8px"><p style="font-size:11px">{{ $edit->foto ? 'Foto unit '.$edit->tipe.'.' : 'Belum ada foto, memakai gambar placeholder.' }}</p></div>@endif
  @if($nonaktif)<div class="bx red" id="nonaktif"><h3>Nonaktifkan unit?</h3><b style="font-size:13px">{{ $nonaktif->tipe }} · {{ $nonaktif->kode }}</b><p>Unit akan disembunyikan dari katalog publik. Data unit dan riwayat pemesanan tetap tersimpan, tidak dihapus.</p>
    <div class="nt"><i class="bi bi-info-circle"></i><div><b>Periksa pengajuan berjalan</b><span>Pastikan pemesanan terkait ditangani admin sebelum menonaktifkan unit.</span></div></div>
    <form method="post" action="{{ route('admin.laptop.toggle', $nonaktif) }}">@csrf<button class="ab p w">Ya, nonaktifkan</button></form><a class="ab w" href="{{ route('admin.laptop') }}">Kembali</a></div>@endif
  @if($hapus)<div class="bx red" id="hapus"><h3>Hapus unit?</h3><b style="font-size:13px">{{ $hapus->tipe }} · {{ $hapus->kode }}</b>
    @if($hapusRiwayat)<p>Unit akan dihapus dari katalog dan daftar ini. Riwayat pemesanan lama tetap tersimpan dan tetap menampilkan nama unitnya.</p>
    @else<p>Unit belum pernah dipesan, jadi akan dihapus permanen beserta foto yang diunggah.</p>@endif
    <div class="nt wr"><i class="bi bi-info-circle"></i><div><b>Tidak bisa dibatalkan</b><span>Jika unit hanya sementara tidak disewakan, gunakan Nonaktifkan.</span></div></div>
    <form method="post" action="{{ route('admin.laptop.destroy', $hapus) }}">@csrf @method('DELETE')<button class="ab p w">Ya, hapus unit</button></form><a class="ab w" href="{{ route('admin.laptop') }}">Kembali</a></div>@endif
  <div class="bx"><h3>Saat menambah unit</h3><p>Pilih Tambah laptop untuk membuka isian kosong: kode, model, kategori, spesifikasi, tarif harian, foto, ketersediaan, dan status aktif.</p></div>
 </div>
</div>
@endsection
