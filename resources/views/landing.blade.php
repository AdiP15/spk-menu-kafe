@extends('layouts.base')
@section('title', 'SPK Evaluasi Menu Kafe')

@php
    $skor = fn ($n) => number_format($n, 3, ',', '.');
    $bobot = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $ada = $ranking->isNotEmpty();
    $jumlahMenu = $hasil['menus']->count();
    $jumlahKriteria = $hasil['criteria']->count();
    $masuk = auth()->check() ? route('dashboard') : route('login');
    $labelMasuk = auth()->check() ? 'Buka ringkasan' : 'Masuk untuk mengelola data';
@endphp

@section('body')
<a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Lewati ke isi</a>

<header class="fixed inset-x-0 top-3 z-40 px-3 sm:px-4">
    <div class="kaca mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-4 rounded-xl px-3 sm:px-4 md:flex-nowrap">
        <a href="{{ route('beranda') }}" class="flex min-h-12 items-center font-display text-xl font-bold">Kafe Senja</a>

        <a href="{{ $masuk }}" class="btn btn-sm md:order-3">{{ auth()->check() ? 'Buka ringkasan' : 'Masuk' }}</a>

        @if ($ada)
            <nav aria-label="Bagian halaman" class="order-3 flex w-full flex-wrap justify-between md:order-2 md:w-auto md:justify-start" data-spy>
                <a href="#kriteria" class="navlink">Kriteria</a>
                <a href="#rumus" class="navlink">Rumus</a>
                <a href="#peringkat" class="navlink">Peringkat</a>
                <a href="#kategori" class="navlink">Kategori</a>
            </nav>
        @endif
    </div>
</header>

<main id="isi">
    {{-- Hero: foto kafe sebagai latar (tag img, bukan CSS background, agar dimuat lebih dulu). Teks di sisi kanan
         karena sisi itu foto yang paling gelap (celemek barista), sehingga kontras teks terjaga. --}}
    <section class="relative isolate flex min-h-[34rem] items-center overflow-hidden bg-espresso-900 pb-14 pt-32 md:pt-28 lg:min-h-[40rem]">
        <img src="{{ asset('images/cafe.jpg') }}" width="1024" height="805" fetchpriority="high" alt="Barista menuang susu ke dalam cangkir kopi"
             class="absolute inset-0 -z-20 size-full object-cover object-[25%_62%]">
        <div class="absolute inset-0 -z-10 bg-espresso-900/75 lg:hidden"></div>
        <div class="absolute inset-0 -z-10 hidden bg-gradient-to-l from-espresso-900/90 via-espresso-900/70 to-espresso-900/5 lg:block"></div>

        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
            <div class="lg:ml-auto lg:max-w-xl">
                <h1 class="font-display text-3xl font-bold leading-tight text-krem-50 sm:text-4xl lg:text-5xl" data-hero>SPK Evaluasi Menu Kafe Menggunakan Metode SAW</h1>
                <div class="mt-7 flex flex-wrap gap-3" data-hero>
                    <a href="{{ $masuk }}" class="btn btn-primary">{{ $labelMasuk }}</a>
                    @if ($ada)<a href="#peringkat" class="btn">Lihat peringkat lengkap</a>@endif
                </div>

                <div class="mt-8 max-w-md border-t border-krem-200/30 pt-4" data-hero>
                    <p class="text-sm font-semibold text-krem-200">Disusun oleh kelompok</p>
                    <ol class="mt-2 space-y-1 text-krem-50">
                        <li class="flex flex-wrap items-baseline justify-between gap-x-4"><span class="font-semibold">Satya Bintara Putra</span><span class="text-sm tabular-nums text-krem-200">202351001</span></li>
                        <li class="flex flex-wrap items-baseline justify-between gap-x-4"><span class="font-semibold">Muhammad Adi Pratama</span><span class="text-sm tabular-nums text-krem-200">202351023</span></li>
                        <li class="flex flex-wrap items-baseline justify-between gap-x-4"><span class="font-semibold">Dafa Nabil Aldiansyah</span><span class="text-sm tabular-nums text-krem-200">202351026</span></li>
                    </ol>
                </div>
                <p class="mt-5 max-w-md text-sm text-krem-200" data-hero>Kafe Senja adalah kafe fiktif. Seluruh data adalah simulasi untuk tugas akhir mata kuliah Sistem Pendukung Keputusan.</p>

                @unless ($ada)
                    <div class="panel mt-8 p-6" data-hero>
                        <p class="font-display text-2xl font-bold">Belum ada data untuk ditampilkan</p>
                        <p class="mt-2 text-espresso-700">Peringkat muncul setelah ada kriteria dengan total bobot 100% dan menu dengan nilai lengkap. Jalankan <span class="font-semibold">php artisan migrate:fresh --seed</span> untuk mengisi data simulasi, atau masuk lalu isi data sendiri.</p>
                    </div>
                @endunless
            </div>
        </div>
    </section>

    @if ($ada)
    {{-- Kriteria: judul menempel di kiri, daftar berbobot di kanan. --}}
    <section id="kriteria" class="scroll-mt-32 border-t border-krem-200 bg-krem-100 py-16 lg:py-24" aria-labelledby="h-kriteria">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_1.4fr]">
            <div class="lg:sticky lg:top-8 lg:self-start" data-scroll>
                <h2 id="h-kriteria" class="font-display text-3xl font-bold sm:text-4xl">Lima hal yang dinilai, dengan bobot berbeda</h2>
                <p class="mt-4 text-espresso-700">Benefit berarti makin besar makin baik. Cost berarti makin kecil makin baik. Total bobot harus tepat 100%; kalau tidak, aplikasi menolak menghitung peringkat.</p>
            </div>
            <ul class="divide-y divide-krem-300" data-fill-group>
                @foreach ($hasil['criteria'] as $c)
                    <li class="py-4 first:pt-0">
                        <div class="flex items-baseline justify-between gap-4">
                            <p><span class="font-bold">{{ $c->kode }}</span> <span class="ml-1">{{ $c->nama }}</span></p>
                            <p class="shrink-0 font-display text-2xl font-bold tabular-nums">{{ $bobot($c->bobot) }}%</p>
                        </div>
                        <div class="bar-track mt-2 bg-krem-200" role="img" aria-label="Bobot {{ $bobot($c->bobot) }} persen dari 100">
                            <div class="bar {{ $c->jenis === 'benefit' ? '' : 'bg-espresso-500' }}" style="width: {{ $c->bobot }}%" data-fill></div>
                        </div>
                        <p class="mt-1 text-xs text-espresso-500">{{ $c->jenis === 'benefit' ? 'Benefit: makin besar makin baik' : 'Cost: makin kecil makin baik' }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Rumus: bagian gelap sebagai jeda ritme; contoh hitung memakai menu peringkat 1 sungguhan. --}}
    <section id="rumus" class="scroll-mt-32 bg-espresso-900 py-16 text-krem-100 lg:py-24" aria-labelledby="h-rumus">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-2">
            <div data-scroll>
                <h2 id="h-rumus" class="font-display text-3xl font-bold text-krem-50 sm:text-4xl">Cara skor dihitung</h2>
                <div class="mt-6 space-y-6">
                    @include('partials.persamaan', ['ket' => 'text-krem-200'])
                    <p class="text-sm text-krem-200"><i>x</i><sub>ij</sub> nilai menu ke-<i>i</i> pada kriteria ke-<i>j</i>; <i>i</i> menunjuk menu (baris), <i>j</i> menunjuk kriteria (kolom). <i>w</i><sub>j</sub> bobot kriteria (persen dibagi 100), <i>n</i> jumlah kriteria.</p>
                    <p class="text-sm text-krem-200">Tulisan <i>i</i> di bawah "maks" atau "min" berarti nilai terbesar atau terkecil dicari di antara semua menu pada kriteria <i>j</i> yang sama. Contoh C1: maks = 340, jadi tiap menu pada C1 dibagi 340.</p>
                </div>
                <p class="mt-6 max-w-md text-krem-200">Nilai terbesar dan terkecil diambil hanya dari menu yang ikut dihitung. Menu yang nilainya belum lengkap dikeluarkan dan diberi tanda.</p>
            </div>

            @if ($contoh)
            <div data-scroll>
                <h3 class="font-display text-xl font-bold text-krem-50">Contoh: {{ $contoh['menu']->nama }}</h3>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <caption class="sr-only">Rincian skor {{ $contoh['menu']->nama }} per kriteria</caption>
                        <thead>
                            <tr class="border-b border-krem-300/40 text-krem-200">
                                <th scope="col" class="py-2 pr-3 font-semibold">Kriteria</th>
                                <th scope="col" class="px-3 py-2 text-right font-semibold">Nilai x</th>
                                <th scope="col" class="px-3 py-2 text-right font-semibold">r</th>
                                <th scope="col" class="py-2 pl-3 text-right font-semibold">Bobot × r</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($contoh['baris'] as $r)
                                <tr class="border-b border-krem-300/20">
                                    <th scope="row" class="py-2.5 pr-3 font-semibold">{{ $r['kriteria']->kode }}</th>
                                    <td class="px-3 py-2.5 text-right tabular-nums">{{ number_format($r['x'], 0, ',', '.') }}</td>
                                    <td class="px-3 py-2.5 text-right tabular-nums">{{ $skor($r['r']) }}</td>
                                    <td class="py-2.5 pl-3 text-right tabular-nums">{{ $skor($r['kontribusi']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="3" class="py-3 pr-3 text-right font-semibold text-krem-50">Skor V</th>
                                <td class="py-3 pl-3 text-right font-display text-2xl font-bold tabular-nums text-krem-50">{{ $skor($contoh['skor']) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </section>

    {{-- Peringkat lengkap: semua menu yang ikut dihitung, langsung dari database lewat SawService. --}}
    <section id="peringkat" class="mx-auto max-w-6xl scroll-mt-44 px-4 py-16 sm:px-6 md:scroll-mt-32 lg:py-24" aria-labelledby="h-peringkat">
        <div data-scroll>
            <h2 id="h-peringkat" class="font-display text-3xl font-bold sm:text-4xl">Peringkat seluruh menu</h2>
            <p class="mt-3 max-w-xl text-espresso-700">{{ $ranking->count() }} menu, semua kategori digabung. Daftar ini mengikuti data di database: menu yang ditambah, diubah, atau dihapus langsung mengubah urutannya.</p>
        </div>
        <ol class="mt-8 gap-x-12 md:columns-2" data-fill-group>
            @foreach ($ranking as $b)
                <li class="mb-4 flex break-inside-avoid items-center gap-3 border-b border-krem-200 pb-3">
                    <span class="w-8 text-right font-display text-xl font-bold {{ $b['peringkat'] === 1 ? 'text-terakota-600' : 'text-espresso-500' }}">{{ $b['peringkat'] }}</span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-baseline justify-between gap-3">
                            <p class="truncate {{ $b['peringkat'] <= 3 ? 'font-bold' : 'font-semibold' }}">{{ $b['menu']->nama }} <span class="ml-1 text-xs font-normal text-espresso-500">{{ \App\Models\Menu::KATEGORI[$b['menu']->kategori] }}</span></p>
                            <p class="tabular-nums {{ $b['peringkat'] <= 3 ? 'font-semibold' : 'text-sm' }}">{{ $skor($b['skor']) }}</p>
                        </div>
                        <div class="bar-track mt-1" role="img" aria-label="Skor {{ $skor($b['skor']) }} dari 1"><div class="bar {{ $b['peringkat'] === 1 ? 'bar-top' : '' }}" style="width: {{ round($b['skor'] * 100, 1) }}%" data-fill></div></div>
                    </div>
                </li>
            @endforeach
        </ol>
        @if ($hasil['incomplete']->isNotEmpty())
            <p class="mt-4 max-w-xl text-sm text-espresso-700" data-scroll>Belum ikut dihitung karena nilainya belum lengkap: {{ $hasil['incomplete']->pluck('nama')->join(', ') }}.</p>
        @endif
    </section>

    {{-- Kategori: tiga juara, tanpa kartu, dipisah garis. --}}
    @if ($juara->isNotEmpty())
    <section id="kategori" class="scroll-mt-32 border-t border-krem-200 bg-krem-100 py-16 lg:py-24" aria-labelledby="h-kategori">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-scroll>
                <h2 id="h-kategori" class="font-display text-3xl font-bold sm:text-4xl">Juara tiap kategori</h2>
                <p class="mt-3 max-w-xl text-espresso-700">Di dalam satu kategori, normalisasi dihitung ulang hanya dari menu kategori itu, jadi skornya tidak sama dengan peringkat gabungan.</p>
            </div>
            <ul class="mt-8 grid divide-y divide-krem-300 md:grid-cols-3 md:divide-x md:divide-y-0" data-scroll>
                @foreach ($juara as $kunci => $k)
                    <li class="py-6 md:px-6 md:first:pl-0 md:last:pr-0">
                        @include('partials.ilustrasi.'.$kunci, ['kelas' => 'h-auto w-40'])
                        <p class="mt-4 text-sm text-espresso-700">{{ $k['label'] }} ({{ $k['jumlah'] }} menu)</p>
                        <p class="mt-1 font-display text-2xl font-bold">{{ $k['juara']['menu']->nama }}</p>
                        <p class="tabular-nums text-espresso-700">Skor {{ $skor($k['juara']['skor']) }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    @endif
    @endif

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20" data-scroll>
        <div class="flex flex-wrap items-center justify-between gap-6">
            <p class="max-w-lg font-display text-2xl font-bold sm:text-3xl">Ubah bobot atau nilai menu, lalu lihat peringkat bergeser.</p>
            <a href="{{ $masuk }}" class="btn btn-primary">{{ $labelMasuk }}</a>
        </div>
    </section>
</main>

<footer class="mx-auto max-w-6xl border-t border-krem-200 px-4 py-6 text-xs text-espresso-500 sm:px-6">
    Kafe Senja, kafe fiktif. Seluruh data adalah simulasi untuk tugas mata kuliah Sistem Pendukung Keputusan.
</footer>

@push('scripts')
    @vite('resources/js/landing.js')
@endpush
@endsection
