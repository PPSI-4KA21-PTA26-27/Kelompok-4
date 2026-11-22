@extends('layouts.app')
@section('title', 'Ulasan pelanggan – rentlaptop.id')
@section('content')
<section class="page"><div class="wrap">
  <div class="crumb">Ulasan</div>
  <h1>Ulasan pelanggan</h1>
  <p class="lead">Cerita dari mereka yang sudah menyewa laptop di rentlaptop.id.@if($total) Rata-rata {{ $rata }} dari 5 bintang ({{ $total }} ulasan).@endif</p>
  @if(session('ok'))<div class="notice ok" style="margin:0 0 20px"><i class="bi bi-check-circle"></i><div><b>{{ session('ok') }}</b></div></div>@endif
  <p style="margin:0 0 24px"><a class="btn" href="{{ route('ulasan.create') }}"><i class="bi bi-pencil-square"></i> Tulis ulasan</a></p>
  @if($u->count())
    <div class="ulasan-grid">@foreach($u as $x) @include('partials.kartu-ulasan', ['u' => $x]) @endforeach</div>
    @if($u->hasPages())<div class="pager2"><a class="btn ghost sm {{ $u->onFirstPage() ? 'dis' : '' }}" href="{{ $u->previousPageUrl() ?: '#' }}">Sebelumnya</a><span>Halaman {{ $u->currentPage() }} dari {{ $u->lastPage() }}</span><a class="btn ghost sm {{ $u->hasMorePages() ? '' : 'dis' }}" href="{{ $u->nextPageUrl() ?: '#' }}">Berikutnya</a></div>@endif
  @else
    <div class="box"><h3>Belum ada ulasan</h3><p>Jadilah yang pertama membagikan pengalamanmu menyewa laptop di rentlaptop.id.</p></div>
  @endif
</div></section>
@endsection
