@extends('layouts.app')
@section('title', 'Ringkasan')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1fr_17rem]">
    <section aria-labelledby="judul-top">
        <div data-reveal>
            <h1 id="judul-top" class="text-3xl font-bold">Lima menu teratas</h1>
            <p class="mt-1 text-espresso-700">Menu yang paling layak dipertahankan atau didorong penjualannya, dari gabungan seluruh kategori.</p>
        </div>

        <div class="mt-5 space-y-3">
            @include('partials.peringatan-bobot')

            @if ($hasil['incomplete']->isNotEmpty())
                <div class="notice notice-warn">
                    {{ $hasil['incomplete']->count() }} menu belum lengkap nilainya dan tidak ikut dihitung:
                    {{ $hasil['incomplete']->pluck('nama')->join(', ') }}.
                    <a href="{{ route('nilai.index') }}" class="font-semibold underline">Lengkapi nilai</a>.
                </div>
            @endif
        </div>

        @if ($top->isNotEmpty())
            <ol class="mt-5 space-y-3" data-reveal>
                @foreach ($top as $baris)
                    <li class="panel flex items-center gap-4 p-4">
                        <span class="w-8 text-center font-display text-2xl font-bold {{ $loop->first ? 'text-terakota-600' : 'text-espresso-500' }}">{{ $baris['peringkat'] }}</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline justify-between gap-3">
                                <p class="truncate font-semibold">{{ $baris['menu']->nama }}</p>
                                <p class="tabular-nums font-semibold">{{ number_format($baris['skor'], 3, ',', '.') }}</p>
                            </div>
                            <div class="bar-track mt-2" role="img" aria-label="Skor {{ number_format($baris['skor'], 3, ',', '.') }} dari 1">
                                <div class="bar {{ $loop->first ? 'bar-top' : '' }}" style="width: {{ round($baris['skor'] * 100, 1) }}%" data-bar></div>
                            </div>
                            <p class="mt-1 text-xs text-espresso-500">{{ \App\Models\Menu::KATEGORI[$baris['menu']->kategori] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <p class="mt-4"><a href="{{ route('perhitungan') }}" class="btn btn-primary">Lihat perhitungan lengkap</a></p>
        @elseif ($hasil['bobotValid'])
            <div class="panel mt-5 p-5">
                <p class="font-semibold">Belum ada menu yang nilainya lengkap.</p>
                <p class="mt-1 text-sm text-espresso-700">Isi nilai tiap menu pada semua kriteria, lalu peringkat akan muncul di sini.</p>
                <a href="{{ route('nilai.index') }}" class="btn btn-primary mt-3">Isi nilai menu</a>
            </div>
        @endif
    </section>

    <aside class="space-y-3 lg:pt-14" aria-label="Isi data" data-reveal>
        <div class="panel p-4">
            <p class="text-sm text-espresso-500">Jumlah menu</p>
            <p class="font-display text-4xl font-bold tabular-nums" data-count="{{ $jumlahMenu }}">{{ $jumlahMenu }}</p>
            <a href="{{ route('menu.index') }}" class="text-sm font-semibold underline">Kelola menu</a>
        </div>
        <div class="panel p-4">
            <p class="text-sm text-espresso-500">Jumlah kriteria</p>
            <p class="font-display text-4xl font-bold tabular-nums" data-count="{{ $jumlahKriteria }}">{{ $jumlahKriteria }}</p>
            <a href="{{ route('kriteria.index') }}" class="text-sm font-semibold underline">Kelola kriteria</a>
        </div>
    </aside>
</div>
@endsection
