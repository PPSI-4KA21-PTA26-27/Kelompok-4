<a class="kartu {{ ($tetap ?? false) ? 'tetap' : '' }} {{ $l->status === 'Tersedia' ? '' : 'habis' }}" href="{{ route('detail', $l->kode) }}">
  <div class="ph"><img src="{{ $l->foto_url }}" alt="{{ $l->tipe }}" loading="lazy">
    <span class="st {{ $l->status === 'Tersedia' ? '' : 'no' }}">{{ $l->status }}</span></div>
  <h3>{{ $l->tipe }}</h3>
  <small class="spek">{{ $l->ringkas }}</small>
  <div class="harga"><p>Rp. {{ number_format($l->harga_harian, 0, ',', '.') }}/hari</p><span class="sewa">Sewa <i class="bi bi-arrow-right"></i></span></div>
</a>
