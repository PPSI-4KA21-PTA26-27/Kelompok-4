<article class="ulasan">
  @if($u->foto_url)<img class="ufoto" src="{{ $u->foto_url }}" alt="Foto {{ $u->nama }}" loading="lazy">@endif
  <div class="st5" role="img" aria-label="{{ $u->rating }} dari 5 bintang">@for($i = 1; $i <= 5; $i++)<span class="{{ $i <= $u->rating ? 'on' : '' }}">★</span>@endfor</div>
  <p class="q">“{{ $u->isi }}”</p>
  <hr>
  <div class="pn2"><span class="av">{{ $u->inisial }}</span><div><b>{{ $u->nama }}</b>@if($u->peran)<small>{{ $u->peran }}</small>@endif</div></div>
</article>
