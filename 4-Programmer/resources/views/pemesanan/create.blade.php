@extends('layouts.app')
@section('title', 'Ajukan sewa laptop – rentlaptop.id')
@section('content')
@php $f = fn ($n) => 'inp'.($errors->has($n) ? ' bad' : ''); @endphp
<section class="frm"><div class="fwrap">
  <div class="fhead">
    <div class="fcrumb">Katalog / Detail laptop / Pengajuan</div>
    <h1>Ajukan sewa laptop</h1>
    <p>Satu formulir untuk satu unit. Setelah dikirim, lanjutkan konfirmasi bersama admin melalui WhatsApp.</p>
  </div>
  <div class="tahap"><span class="on">1 · Isi data</span><span>2 · Kirim pengajuan</span><span>3 · Konfirmasi WhatsApp</span></div>

  <form method="post" action="{{ route('pemesanan.store', $l->kode) }}" novalidate>@csrf
   <div class="fcard">
    <h2>01 · Unit &amp; jadwal</h2>
    <div class="fld"><label>Unit dipilih *</label><input class="inp ro" value="{{ $l->tipe }}" readonly></div>
    <div class="jadwal">
      <div class="fld"><label for="durasi">Durasi (hari) *</label><input class="{{ $f('durasi') }}" id="durasi" name="durasi" type="number" min="1" max="365" value="{{ old('durasi', $durasi) }}"><p class="fh">Minimum 1 hari</p>@error('durasi')<p class="ferr">{{ $message }}</p>@enderror</div>
      <div class="fld"><label for="mulai">Tanggal mulai *</label><input class="{{ $f('tanggal_mulai') }}" id="mulai" name="tanggal_mulai" type="date" min="{{ $mulai }}" value="{{ old('tanggal_mulai', $mulai) }}">@error('tanggal_mulai')<p class="ferr">{{ $message }}</p>@enderror</div>
      <div class="fld"><label for="selesai">Tanggal Selesai *</label><input class="inp" id="selesai" type="date" value=""></div>
    </div>
    <div class="fnote"><i class="bi bi-info-circle"></i><div><b id="n-judul">Rencana pengembalian</b><span id="n-desc">Jadwal final diperiksa oleh admin.</span></div></div>
    @php $tf = $l->tarif; $rpf = fn ($v) => 'Rp'.number_format($v, 0, ',', '.'); @endphp
    <h3>Tarif sewa</h3>
    <div class="ftarif">
      <div><span>1–2 hari</span><b>{{ $rpf($tf['t12']) }} / hari</b></div>
      <div><span>3–6 hari</span><b>{{ $rpf($tf['t3']) }} / hari</b></div>
      <div><span>Mingguan (7 hari)</span><b>{{ $rpf($tf['mg']) }} <small>(setara {{ $rpf($tf['t7']) }}/hari)</small></b></div>
      <div><span>Bulanan (30 hari)</span><b>{{ $rpf($tf['bl']) }} <small>(setara {{ $rpf($tf['t30']) }}/hari)</small></b></div>
    </div>
    <h3>Ringkasan pengajuan</h3>
    <div class="runit">{{ $l->tipe }}</div>
    <div class="rrinci"><small>Tanggal mulai</small><b id="r-mulai">-</b></div>
    <div class="rrinci"><small>Rencana pengembalian</small><b id="r-kembali">-</b></div>
    <div class="rrinci"><small>Durasi</small><b id="r-durasi">-</b></div>
    <hr>
    <div class="rrinci"><small>Estimasi biaya sewa</small><strong class="rbiaya" id="r-biaya">-</strong><span class="fh" id="r-rincian"></span><span class="fh">Belum termasuk ongkir bila menggunakan pengiriman. Bukan tagihan pembayaran.</span></div>
   </div>

   <div class="fcard">
    <h2>02 · Identitas &amp; kontak</h2>
    <div class="fld"><label for="nama">Nama lengkap *</label><input class="{{ $f('nama') }}" id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name">@error('nama')<p class="ferr">{{ $message }}</p>@enderror</div>
    <div class="fld"><label for="telepon">Nomor telepon / WhatsApp *</label><input class="{{ $f('telepon') }}" id="telepon" name="telepon" type="tel" value="{{ old('telepon') }}" placeholder="08xx xxxx xxxx" autocomplete="tel"><p class="fh">Gunakan nomor aktif yang dapat dihubungi.</p>@error('telepon')<p class="ferr">{{ $message }}</p>@enderror</div>
    <div class="fld"><label for="kel">Kontak keluarga</label><input class="inp g" id="kel" name="kontak_keluarga" value="{{ old('kontak_keluarga') }}" placeholder="Nama &amp; nomor anggota keluarga"></div>
    <div class="dua2">
      <div class="fld"><label for="ig">Instagram</label><input class="inp g" id="ig" name="instagram" value="{{ old('instagram') }}" placeholder="@nama_pengguna"></div>
      <div class="fld"><label for="li">LinkedIn</label><input class="inp g" id="li" name="linkedin" value="{{ old('linkedin') }}" placeholder="Tautan profil LinkedIn"></div>
    </div>
    <p class="fh">Kelengkapan kontak keluarga dan profil sosial akan dikonfirmasi admin. Kolom bertanda * merupakan data inti pengajuan.</p>
   </div>

   <div class="fcard">
    <h2>03 · Alamat &amp; kebutuhan</h2>
    <div class="fld"><label for="rumah">Alamat rumah</label><textarea class="inp g" id="rumah" name="alamat_rumah" rows="3" placeholder="Tulis alamat rumah lengkap">{{ old('alamat_rumah') }}</textarea></div>
    <div class="fld"><label for="kantor">Alamat kantor/Universitas</label><textarea class="inp g" id="kantor" name="alamat_kantor" rows="3" placeholder="Tulis alamat kantor, jika relevan">{{ old('alamat_kantor') }}</textarea></div>
    <div class="fld"><label for="alasan">Alasan sewa</label><textarea class="inp" id="alasan" name="alasan" rows="3" placeholder="Mis. kebutuhan kerja selama perangkat utama diperbaiki.">{{ old('alasan') }}</textarea></div>
    <div class="fnote"><i class="bi bi-info-circle"></i><div><b>Tentang data pribadimu</b><span>Data identitas, kontak, alamat, dan akun sosial digunakan untuk pemeriksaan pengajuan oleh admin dan tidak ditampilkan di katalog publik. Kebutuhan data pendukung dikonfirmasi admin.</span></div></div>
   </div>

   <div class="fcard fkirim">
    <p class="fh">Dengan mengajukan, kamu memahami bahwa jadwal dan ketentuan perlu dikonfirmasi admin. Tidak ada pembayaran pada formulir ini.</p>
    <button class="btn full"><i class="bi bi-arrow-right"></i> Ajukan &amp; lanjut ke WhatsApp</button>
    <p class="fh" style="font-size:10px">Pengajuan disimpan sebagai Menunggu Konfirmasi, lalu ringkasan diteruskan ke WhatsApp.</p>
   </div>
   <div class="fnote"><i class="bi bi-info-circle"></i><div><b>Butuh bantuan?</b><span>Pertanyaan tentang pengiriman, pembayaran, dan kelayakan penyewa ditangani admin. WhatsApp: {{ config('rentlaptop.telp') }}.</span></div></div>
  </form>
</div></section>
<script src="{{ asset('js/tarif.js') }}"></script>
<script>
(function(){
  var T=@json($l->tarif),$=function(i){return document.getElementById(i)},d=$('durasi'),m=$('mulai'),s=$('selesai');
  function fmt(x){return x.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}
  function P(v){var p=v.split('-');return new Date(+p[0],+p[1]-1,+p[2])}
  function A(x,n){var y=new Date(x);y.setDate(y.getDate()+n);return y}
  function I(x){return x.getFullYear()+'-'+String(x.getMonth()+1).padStart(2,'0')+'-'+String(x.getDate()).padStart(2,'0')}
  function rp(v){return 'Rp'+v.toLocaleString('id-ID')}
  function rincian(h){
    if(h<=2)return 'Rincian: '+h+' hari × '+rp(T.t12);
    if(h<=6)return 'Rincian: '+h+' hari × '+rp(T.t3);
    if(h<30)return h%7===0?'Rincian: '+(h/7)+' paket mingguan × '+rp(T.mg):'Rincian: '+h+' hari × '+rp(T.t7)+' (tarif mingguan)';
    return h%30===0?'Rincian: '+(h/30)+' paket bulanan × '+rp(T.bl):'Rincian: '+h+' hari × '+rp(T.t30)+' (tarif bulanan)'}
  function upd(){
    var n=Math.max(1,parseInt(d.value,10)||1);
    if(!m.value){return}
    var a=P(m.value),e=A(a,n);s.value=I(e);s.min=I(A(a,1));
    $('n-judul').textContent='Rencana pengembalian: '+fmt(e);
    $('n-desc').textContent='Durasi '+n+' hari sejak '+fmt(a)+'. Jadwal final diperiksa oleh admin.';
    $('r-mulai').textContent=fmt(a);$('r-kembali').textContent=fmt(e);$('r-durasi').textContent=n+' hari';
    $('r-biaya').textContent='Rp '+hitungSewa(T,n).toLocaleString('id-ID');
    $('r-rincian').textContent=rincian(n);
  }
  d.addEventListener('input',upd);m.addEventListener('change',upd);
  s.addEventListener('change',function(){if(!m.value||!s.value)return;var n=Math.round((P(s.value)-P(m.value))/864e5);d.value=Math.max(1,n);upd()});
  upd();
})();
</script>
@endsection
