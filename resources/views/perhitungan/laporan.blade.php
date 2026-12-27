@extends('layouts.base')
@section('title', 'Laporan peringkat')

@php
    $fmt = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $criteria = $hasil['criteria'];
@endphp

@section('body')
<main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
    <div class="no-print mb-6 flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
        <a href="{{ route('perhitungan', array_filter(['kategori' => $kategori])) }}" class="btn">Kembali ke perhitungan</a>
    </div>

    <header class="border-b border-krem-300 pb-4">
        <h1 class="text-3xl font-bold">Laporan Peringkat Menu Kafe Senja</h1>
        <p class="mt-1 text-sm text-espresso-700">
            Metode SAW · Kategori: {{ $kategori ? \App\Models\Menu::KATEGORI[$kategori] : 'Semua kategori' }} ·
            Dicetak {{ now()->locale('id')->translatedFormat('d F Y') }}
        </p>
        <p class="mt-1 text-xs text-espresso-500">Kafe fiktif; seluruh data adalah simulasi.</p>
    </header>

    <section class="mt-6">
        <h2 class="text-xl font-bold">Kriteria dan bobot</h2>
        <div class="table-wrap mt-2">
            <table class="tbl">
                <thead><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th class="num">Bobot</th></tr></thead>
                <tbody>
                @foreach ($hasil['criteria'] as $c)
                    <tr><td>{{ $c->kode }}</td><td>{{ $c->nama }}</td><td>{{ ucfirst($c->jenis) }}</td><td class="num">{{ $fmt($c->bobot) }}%</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @if ($hasil['matrix']->isNotEmpty())
    <section class="mt-6">
        <h2 class="text-xl font-bold">1. Matriks keputusan (X)</h2>
        <p class="mt-1 text-sm">Nilai asli menu ke-<i>i</i> pada kriteria ke-<i>j</i> (<i>x</i><sub>ij</sub>). Baris terakhir adalah pembanding normalisasi: nilai maksimum untuk benefit dan minimum untuk cost.</p>
        <div class="table-wrap mt-2">
            <table class="tbl">
                <thead><tr><th>Menu</th>@foreach ($criteria as $c)<th class="num">{{ $c->kode }}<br><span class="font-normal">{{ $c->jenis }}</span></th>@endforeach</tr></thead>
                <tbody>
                @foreach ($hasil['matrix'] as $row)
                    <tr><td class="font-semibold">{{ $row['menu']->nama }}</td>@foreach ($criteria as $c)<td class="num">{{ $fmt($row['x'][$c->id]) }}</td>@endforeach</tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr class="font-semibold">
                        <td class="px-3 py-2">Pembanding</td>
                        @foreach ($criteria as $c)
                            @php $kolom = $hasil['matrix']->map(fn ($r) => $r['x'][$c->id]); @endphp
                            <td class="num px-3 py-2">{{ $fmt($c->jenis === 'benefit' ? $kolom->max() : $kolom->min()) }}</td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
    @endif

    @if ($hasil['normalized']->isNotEmpty())
    <section class="mt-6">
        <h2 class="text-xl font-bold">2. Matriks normalisasi (R)</h2>
        <p class="mt-1 text-sm">Nilai diubah ke skala 0 sampai 1. Benefit: nilai dibagi nilai terbesar. Cost: nilai terkecil dibagi nilai menu.</p>
        <div class="mt-2 space-y-3">@include('partials.persamaan', ['tampil' => ['benefit', 'cost', 'pembanding']])</div>
        <div class="table-wrap mt-3">
            <table class="tbl">
                <thead><tr><th>Menu</th>@foreach ($criteria as $c)<th class="num">{{ $c->kode }}</th>@endforeach</tr></thead>
                <tbody>
                @foreach ($hasil['normalized'] as $row)
                    <tr><td class="font-semibold">{{ $row['menu']->nama }}</td>@foreach ($criteria as $c)<td class="num">{{ number_format($row['r'][$c->id], 3, ',', '.') }}</td>@endforeach</tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif

    @if ($hasil['weighted']->isNotEmpty())
    <section class="mt-6">
        <h2 class="text-xl font-bold">3. Matriks terbobot (Y)</h2>
        <p class="mt-1 text-sm">Nilai normalisasi dikali bobot kriteria (persen dibagi 100). Kolom terakhir menjumlahkan satu baris menjadi skor V. Angka dibulatkan 3 desimal.</p>
        <div class="mt-2 space-y-3">@include('partials.persamaan', ['tampil' => ['terbobot']])</div>
        <div class="table-wrap mt-3">
            <table class="tbl">
                <thead><tr><th>Menu</th>@foreach ($criteria as $c)<th class="num">{{ $c->kode }}<br><span class="font-normal">w = {{ number_format($c->bobot / 100, 2, ',', '.') }}</span></th>@endforeach<th class="num">V = Σ</th></tr></thead>
                <tbody>
                @foreach ($hasil['weighted'] as $row)
                    <tr><td class="font-semibold">{{ $row['menu']->nama }}</td>@foreach ($criteria as $c)<td class="num">{{ number_format($row['y'][$c->id], 3, ',', '.') }}</td>@endforeach<td class="num font-bold">{{ number_format($row['skor'], 3, ',', '.') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif

    <section class="mt-6">
        <h2 class="text-xl font-bold">4. Skor akhir dan peringkat</h2>
        <div class="mt-2 space-y-3">@include('partials.persamaan', ['tampil' => ['skor']])</div>
        @if ($hasil['ranking']->isEmpty())
            <p class="mt-2 text-sm">
                @if (! $hasil['bobotValid'])
                    Peringkat tidak dihitung karena total bobot {{ $fmt($hasil['totalBobot']) }}%, bukan 100%.
                @else
                    Belum ada menu dengan nilai lengkap pada kategori ini.
                @endif
            </p>
        @else
            <div class="table-wrap mt-2">
                <table class="tbl">
                    <thead><tr><th>#</th><th>Menu</th><th>Kategori</th><th class="num">Skor V</th></tr></thead>
                    <tbody>
                    @foreach ($hasil['ranking'] as $b)
                        <tr><td class="font-bold">{{ $b['peringkat'] }}</td><td class="font-semibold">{{ $b['menu']->nama }}</td><td>{{ \App\Models\Menu::KATEGORI[$b['menu']->kategori] }}</td><td class="num">{{ number_format($b['skor'], 3, ',', '.') }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($hasil['incomplete']->isNotEmpty())
        <p class="mt-4 text-sm">Tidak ikut dihitung karena nilai belum lengkap: {{ $hasil['incomplete']->pluck('nama')->join(', ') }}.</p>
    @endif
</main>
@endsection
