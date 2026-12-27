@extends('layouts.app')
@section('title', 'Perhitungan SAW')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
    <div>
        <h1 class="text-3xl font-bold">Perhitungan SAW</h1>
        <p class="mt-1 text-espresso-700">Pilih kategori untuk membandingkan menu hanya di dalam kategori itu.</p>
    </div>
    <a href="{{ route('laporan', array_filter(['kategori' => $kategori])) }}" class="btn btn-primary" target="_blank" rel="noopener">Cetak laporan</a>
</div>


<nav class="segmen mt-5" aria-label="Filter kategori" data-filter data-reveal>
    @include('perhitungan._filter')
</nav>

<div id="hasil" class="mt-6" aria-live="polite">
    @include('perhitungan._hasil')
</div>
@endsection
