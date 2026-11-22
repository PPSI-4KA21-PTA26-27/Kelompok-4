@extends('layouts.admin')
@section('title', 'Ulasan')
@section('content')
<div class="crumb">ADMIN / ULASAN</div>
<div class="tt"><div><h1>Ulasan pelanggan</h1><p>Moderasi ulasan yang masuk dari website. Ulasan yang dihapus tidak bisa dipulihkan.</p></div></div>
<div class="stat" style="grid-template-columns:repeat(3,1fr)">
  <div class="pn"><div class="l">Total ulasan</div><div class="v">{{ $total }}</div></div>
  <div class="pn"><div class="l">Rata-rata bintang</div><div class="v">{{ $total ? $rata : '–' }}</div></div>
  <div class="pn"><div class="l">Bintang 1–2</div><div class="v">{{ $rendah }}</div></div>
</div>
<form class="pn fl" method="get">
  <div class="grow"><label class="f" for="q">Pencarian</label><input class="in g" id="q" name="q" value="{{ request('q') }}" placeholder="Nama atau isi ulasan…"></div>
  <div style="width:200px"><label class="f" for="b">Bintang</label><select class="sel" id="b" name="bintang" onchange="this.form.submit()"><option value="">Semua</option>@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected(request('bintang') == $i)>{{ $i }} bintang</option>@endfor</select></div>
  <div style="padding-top:26px"><a class="ab" href="{{ route('admin.ulasan') }}">Reset</a></div>
</form>
@if($u->count())
<form method="post" action="{{ route('admin.ulasan.massal') }}" onsubmit="return confirm('Hapus ulasan yang dipilih secara permanen?')">@csrf
  <div class="fm" style="align-items:center"><label style="display:flex;gap:8px;align-items:center;font-size:12px"><input type="checkbox" id="semua"> Pilih semua di halaman ini</label><button class="ab" style="height:36px"><i class="bi bi-trash"></i> Hapus terpilih</button></div>
  <div class="tb" style="margin-top:12px"><div class="tw">
    <div class="th"><span class="u1"></span><span class="u2">Ulasan</span><span class="u3">Pengulas</span><span class="u4"></span></div>
    @foreach($u as $x)
    <div class="tr">
      <span class="u1"><input type="checkbox" name="ids[]" value="{{ $x->id }}" class="cek" aria-label="Pilih ulasan {{ $x->nama }}"></span>
      <div class="u2"><span class="bint" aria-label="{{ $x->rating }} dari 5 bintang">{{ str_repeat('★', $x->rating) }}{{ str_repeat('☆', 5 - $x->rating) }}</span><p>{{ $x->isi }}</p>@if($x->foto_url)<img class="uimg" src="{{ $x->foto_url }}" alt="">@endif</div>
      <div class="u3"><b>{{ $x->nama }}</b><small>{{ $x->peran ? $x->peran.' · ' : '' }}{{ $x->created_at->translatedFormat('j M Y · H.i') }}</small></div>
      <div class="u4"><button type="submit" form="hapus-{{ $x->id }}" class="lk" style="background:none;border:0;cursor:pointer;font-family:inherit">Hapus</button></div>
    </div>@endforeach
  </div>
  <div class="pager"><span>Menampilkan {{ $u->firstItem() }}–{{ $u->lastItem() }} dari {{ $u->total() }} ulasan</span>
    <div><a class="pg {{ $u->onFirstPage() ? 'dis' : '' }}" href="{{ $u->previousPageUrl() ?: '#' }}">Sebelumnya</a>
    <a class="pg {{ $u->hasMorePages() ? '' : 'dis' }}" href="{{ $u->nextPageUrl() ?: '#' }}">Berikutnya</a></div></div></div>
</form>
@foreach($u as $x)<form id="hapus-{{ $x->id }}" method="post" action="{{ route('admin.ulasan.destroy', $x) }}" onsubmit="return confirm('Hapus ulasan dari {{ e($x->nama) }}?')">@csrf @method('DELETE')</form>@endforeach
<script>document.getElementById('semua').addEventListener('change',function(){document.querySelectorAll('.cek').forEach(function(c){c.checked=this.checked}.bind(this))});</script>
@else
<div class="bx" style="max-width:560px"><h3>Belum ada ulasan</h3><p>Ulasan yang masuk dari website akan tampil di sini.</p></div>
@endif
@endsection
