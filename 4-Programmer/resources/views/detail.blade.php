@extends('layouts.app')
@section('title', $laptop->tipe.' – rentlaptop.id')
@php
  $tersedia = $laptop->status === 'Tersedia';
  $wa = 'https://wa.me/'.config('rentlaptop.wa').'?text='.rawurlencode('Halo Admin rentlaptop.id, saya tertarik dengan '.$laptop->tipe.' ('.$laptop->kode.').');
  $spek = ['Prosesor' => $laptop->prosesor, 'Memori' => $laptop->memori, 'Penyimpanan' => $laptop->penyimpanan, 'Layar' => $laptop->layar, 'Grafis' => $laptop->grafis, 'Sistem operasi' => $laptop->sistem_operasi];
@endphp
@section('content')
<section class="dtl">
  <div class="crumb2"><a href="{{ route('katalog') }}">Katalog</a>/Detail Laptop</div>
  <div class="dtop">
    <div>
      <div class="dfoto"><img src="{{ $laptop->foto_detail_url }}" alt="{{ $laptop->tipe }}"></div>
      <p class="dcap">Contoh unit {{ $laptop->tipe }}</p>
    </div>
    <div class="dinfo">
      <div class="dst {{ $tersedia ? '' : 'no' }}">{{ $laptop->status }}</div>
      <h1>{{ $laptop->tipe }}</h1>
      <p class="ddesk">{{ $laptop->deskripsi ?: 'Perangkat ringkas untuk pekerjaan kantor, belajar, dan produktivitas sehari-hari.' }}</p>
      @php $th = $laptop->tarif; $rph = fn ($v) => 'Rp. '.number_format($v, 0, ',', '.'); @endphp
      <div class="dharga">
        <span><b>{{ $rph($th['t12']) }}<i>/hari</i></b><small>Harian</small></span>
        <span><b>{{ $rph($th['t7']) }}<i>/hari</i></b><small>Paket mingguan</small></span>
        <span><b>{{ $rph($th['t30']) }}<i>/hari</i></b><small>Paket bulanan</small></span>
      </div>
      <div class="stepper" role="group" aria-label="Durasi sewa (hari)">
        <button type="button" data-step="-1" aria-label="Kurangi hari">-</button><output id="hari" aria-live="polite">1</output><button type="button" data-step="1" aria-label="Tambah hari">+</button>
      </div>
      <p class="dhint">Pilih hari | Minimal 1 hari</p>
      <p class="destimasi">Estimasi sewa <b id="est">—</b></p>
      <a class="dsewa dsk js-sewa" href="{{ route('pemesanan.create', $laptop->kode) }}" @unless($tersedia) aria-disabled="true" @endunless>Sewa Laptop Ini</a>
    </div>
  </div>

  <div class="dbawah">
    <div>
      <h3>Spesifikasi unit</h3>
      <div class="dbox">
        @foreach($spek as $k => $v)<div class="baris"><span>{{ $k }}</span><b>{{ $v ?: '—' }}</b></div>@endforeach
      </div>
      @php $tf = $laptop->tarif; $rpf = fn ($v) => 'Rp'.number_format($v, 0, ',', '.'); @endphp
      <h3 style="margin-top:28px">Tarif sewa</h3>
      <div class="dbox">
        <div class="baris"><span>1–2 hari</span><b>{{ $rpf($tf['t12']) }} / hari</b></div>
        <div class="baris"><span>3–6 hari</span><b>{{ $rpf($tf['t3']) }} / hari</b></div>
        <div class="baris"><span>Mingguan (7 hari)</span><b>{{ $rpf($tf['mg']) }} <small style="font-weight:400;color:#70717b">(setara {{ $rpf($tf['t7']) }}/hari)</small></b></div>
        <div class="baris"><span>Bulanan (30 hari)</span><b>{{ $rpf($tf['bl']) }} <small style="font-weight:400;color:#70717b">(setara {{ $rpf($tf['t30']) }}/hari)</small></b></div>
      </div>
      <p class="dnote">Tarif per hari mengikuti total durasi sewa dan berlaku untuk semua hari, mis. 8 hari × Rp100.000 = Rp800.000. Estimasi belum termasuk ongkir.</p>
    </div>
    <div class="dbox sebelum">
      <h3>Sebelum mengajukan</h3>
      <p>Satu pengajuan untuk satu unit laptop. Siapkan identitas dan data kontakmu, lalu isi tanggal mulai serta durasi.</p>
      <p>Tanpa deposit. Pembayaran, pengiriman, dan ketentuan pemakaian dibahas langsung dengan admin.</p>
      <a class="lanjut" href="{{ route('informasi') }}">Baca Informasi Sewa →</a>
      @unless($tersedia)<hr><small>Pengajuan dinonaktifkan; admin tetap dapat dihubungi untuk alternatif jadwal.</small>@endunless
    </div>
  </div>

  <a class="tanya dwide dsk" href="{{ $wa }}" target="_blank" rel="noopener"><i class="bi bi-chat-fill"></i> Tanya Admin</a>
  <a class="dcta dmb js-sewa" href="{{ route('pemesanan.create', $laptop->kode) }}" @unless($tersedia) aria-disabled="true" @endunless>Sewa Laptop Ini</a>
  <a class="tanya dmb" href="{{ $wa }}" target="_blank" rel="noopener"><i class="bi bi-chat-fill"></i> Tanya Admin</a>
</section>
<script src="{{ asset('js/tarif.js') }}"></script>
<script>
(function(){var T=@json($laptop->tarif),e=document.getElementById('est'),rp=function(v){return 'Rp'+v.toLocaleString('id-ID')},n=1,o=document.getElementById('hari'),L=[].slice.call(document.querySelectorAll('.js-sewa')),base=L[0].getAttribute('href');
function t(){o.textContent=n;e.textContent=rp(hitungSewa(T,n));L.forEach(function(a){if(a.getAttribute('aria-disabled')!=='true')a.setAttribute('href',base+(base.indexOf('?')<0?'?':'&')+'durasi='+n)})}
document.querySelectorAll('.stepper button').forEach(function(b){b.addEventListener('click',function(){n=Math.max(1,Math.min(365,n+parseInt(b.dataset.step,10)));t()})});t()})();
</script>
@endsection
