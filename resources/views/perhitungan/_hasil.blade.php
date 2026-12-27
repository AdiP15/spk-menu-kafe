@php
    $fmt = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $criteria = $hasil['criteria'];
    $adaMatriks = $hasil['matrix']->isNotEmpty();
@endphp

<div class="space-y-3">
    @include('partials.peringatan-bobot')

    @if ($hasil['incomplete']->isNotEmpty())
        <div class="notice notice-warn">
            <strong>{{ $hasil['incomplete']->count() }} menu belum lengkap</strong> dan tidak ikut dihitung:
            {{ $hasil['incomplete']->pluck('nama')->join(', ') }}.
            <a href="{{ route('nilai.index') }}" class="font-semibold underline">Lengkapi nilai</a>.
        </div>
    @endif
</div>

@if ($hasil['ranking']->isEmpty() && $hasil['bobotValid'])
    <div class="panel mt-8 p-5">
        <p class="font-semibold">Tidak ada menu yang bisa dihitung{{ $kategori ? ' pada kategori ini' : '' }}.</p>
        <p class="mt-1 text-sm text-espresso-700">Peringkat muncul setelah ada menu dengan nilai lengkap pada semua kriteria.</p>
        <a href="{{ route('nilai.index') }}" class="btn btn-primary mt-3">Isi nilai menu</a>
    </div>
@endif

@if ($adaMatriks)
    <section class="mt-10" aria-labelledby="h-keputusan">
        <h2 id="h-keputusan" class="text-2xl font-bold">1. Matriks keputusan (X)</h2>
        <p class="mt-1 text-sm text-espresso-700">Nilai asli (x) tiap menu. Baris terakhir adalah pembanding normalisasi: nilai maksimum untuk benefit, minimum untuk cost.</p>
        <div class="mt-3 rounded-lg border border-krem-200 bg-white p-4 text-sm text-espresso-700">
            <p><math><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math> adalah nilai asli menu ke-<i>i</i> pada kriteria ke-<i>j</i>, apa adanya dari data nilai. <i>i</i> menunjuk baris (menu) dan <i>j</i> menunjuk kolom (kriteria). Baris pembanding di bagian bawah tabel dipakai pada rumus normalisasi: <math><munder><mi>maks</mi><mi>i</mi></munder><mo>&#x2061;</mo><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math> untuk kolom benefit dan <math><munder><mi>min</mi><mi>i</mi></munder><mo>&#x2061;</mo><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math> untuk kolom cost, yaitu nilai terbesar atau terkecil di antara semua menu yang ikut dihitung.</p>
        </div>
        <div class="table-wrap mt-3">
            <table class="tbl">
                <thead>
                    <tr><th>Menu</th>@foreach ($criteria as $c)<th class="num" title="{{ $c->nama }}">{{ $c->kode }}<br><span class="font-normal">{{ $c->jenis }}</span></th>@endforeach</tr>
                </thead>
                <tbody>
                @foreach ($hasil['matrix'] as $row)
                    <tr><td class="font-semibold">{{ $row['menu']->nama }}</td>@foreach ($criteria as $c)<td class="num">{{ $fmt($row['x'][$c->id]) }}</td>@endforeach</tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-krem-100 font-semibold">
                        <td class="px-3 py-2.5">Pembanding</td>
                        @foreach ($criteria as $c)
                            @php $kolom = $hasil['matrix']->map(fn ($r) => $r['x'][$c->id]); @endphp
                            <td class="num px-3 py-2.5">{{ $fmt($c->jenis === 'benefit' ? $kolom->max() : $kolom->min()) }}</td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
@endif

@if ($hasil['normalized']->isNotEmpty())
    <section class="mt-10" aria-labelledby="h-normalisasi">
        <h2 id="h-normalisasi" class="text-2xl font-bold">2. Matriks normalisasi (R)</h2>
        <p class="mt-1 text-sm text-espresso-700">Dihitung ulang setiap kali kategori diganti.</p>
        <div class="mt-4 grid gap-6 rounded-lg border border-krem-200 bg-white p-4 lg:grid-cols-[1fr_1.2fr]">
            <div class="space-y-5">@include('partials.persamaan', ['tampil' => ['benefit', 'cost', 'pembanding']])</div>
            <dl class="space-y-2 text-sm text-espresso-700">
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math></dt> <dd class="inline">nilai normalisasi pada skala 0 sampai 1, supaya kriteria berbeda satuan (porsi, rupiah, menit) bisa dijumlahkan. Nilai 1 berarti terbaik pada kriteria itu.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900">Benefit</dt> <dd class="inline">makin besar makin baik, jadi nilai dibagi nilai terbesar.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900">Cost</dt> <dd class="inline">makin kecil makin baik, jadi nilai terkecil dibagi nilai menu. Menu dengan biaya, waktu, atau sisa bahan paling kecil mendapat 1.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900">maks dan min</dt> <dd class="inline">bukan perhitungan, hanya memilih nilai terbesar atau terkecil dari daftar <math><msub><mi>x</mi><mrow><mn>1</mn><mi>j</mi></mrow></msub></math> sampai <math><msub><mi>x</mi><mrow><mi>m</mi><mi>j</mi></mrow></msub></math>, dengan <i>m</i> jumlah menu yang ikut dihitung. <i>i</i> di bawahnya berarti pencarian dilakukan di antara semua menu pada kriteria <i>j</i> yang sama. Saat kategori difilter, hanya menu kategori itu yang dibandingkan.</dd></div>
            </dl>
        </div>
        <div class="table-wrap mt-3">
            <table class="tbl">
                <thead>
                    <tr><th>Menu</th>@foreach ($criteria as $c)<th class="num" title="{{ $c->nama }}">{{ $c->kode }}<br><span class="font-normal">bobot {{ $fmt($c->bobot) }}%</span></th>@endforeach</tr>
                </thead>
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
    <section class="mt-10" aria-labelledby="h-terbobot">
        <h2 id="h-terbobot" class="text-2xl font-bold">3. Matriks terbobot (Y)</h2>
        <p class="mt-1 text-sm text-espresso-700">Tiap nilai normalisasi dikali bobot kriterianya. Kolom terakhir menjumlahkan satu baris menjadi skor V. Angka dibulatkan 3 desimal.</p>
        <div class="mt-4 grid gap-6 rounded-lg border border-krem-200 bg-white p-4 lg:grid-cols-[1fr_1.2fr]">
            <div>@include('partials.persamaan', ['tampil' => ['terbobot']])</div>
            <dl class="space-y-2 text-sm text-espresso-700">
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>y</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math></dt> <dd class="inline">sumbangan kriteria ke-<i>j</i> pada skor menu ke-<i>i</i>.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>w</mi><mi>j</mi></msub></math></dt> <dd class="inline">bobot kriteria ke-<i>j</i> sebagai pecahan (persen dibagi 100), terlihat di judul kolom.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math></dt> <dd class="inline">nilai normalisasi dari tabel langkah 2.</dd></div>
            </dl>
        </div>
        <div class="table-wrap mt-3">
            <table class="tbl">
                <thead>
                    <tr><th>Menu</th>@foreach ($criteria as $c)<th class="num" title="{{ $c->nama }}">{{ $c->kode }}<br><span class="font-normal">w = {{ number_format($c->bobot / 100, 2, ',', '.') }}</span></th>@endforeach<th class="num">V = Σ</th></tr>
                </thead>
                <tbody>
                @foreach ($hasil['weighted'] as $row)
                    <tr><td class="font-semibold">{{ $row['menu']->nama }}</td>@foreach ($criteria as $c)<td class="num">{{ number_format($row['y'][$c->id], 3, ',', '.') }}</td>@endforeach<td class="num font-bold">{{ number_format($row['skor'], 3, ',', '.') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif

@if ($hasil['ranking']->isNotEmpty())
    <section class="mt-10" aria-labelledby="h-peringkat">
        <h2 id="h-peringkat" class="text-2xl font-bold">4. Skor akhir dan peringkat</h2>
        <p class="mt-1 text-sm text-espresso-700">V = jumlah (bobot × nilai normalisasi). Makin dekat ke 1, makin layak.</p>
        <div class="mt-4 grid gap-6 rounded-lg border border-krem-200 bg-white p-4 lg:grid-cols-[1fr_1.2fr]">
            <div>@include('partials.persamaan', ['tampil' => ['skor']])</div>
            <dl class="space-y-2 text-sm text-espresso-700">
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>V</mi><mi>i</mi></msub></math></dt> <dd class="inline">skor akhir menu ke-<i>i</i>. Makin besar makin layak; urutan skor menjadi peringkat.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>w</mi><mi>j</mi></msub></math></dt> <dd class="inline">bobot kriteria ke-<i>j</i> sebagai pecahan (persen dibagi 100), totalnya 1.</dd></div>
                <div><dt class="inline font-semibold text-espresso-900"><math><msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></math></dt> <dd class="inline">nilai normalisasi menu ke-<i>i</i> pada kriteria ke-<i>j</i> (tabel langkah 2).</dd></div>
                <div><dt class="inline font-semibold text-espresso-900"><i>n</i></dt> <dd class="inline">jumlah kriteria.</dd></div>
                @if ($criteria->isNotEmpty())
                    <div class="pt-1"><dt class="inline font-semibold text-espresso-900">Bobot saat ini:</dt> <dd class="inline">@foreach ($criteria as $c)<math><msub><mi>w</mi><mn>{{ preg_replace('/\D/', '', $c->kode) ?: $loop->iteration }}</mn></msub></math> ({{ $c->kode }}) = {{ number_format($c->bobot / 100, 2, ',', '.') }}{{ $loop->last ? '.' : '; ' }}@endforeach Total {{ number_format($hasil['totalBobot'] / 100, 2, ',', '.') }}.</dd></div>
                @endif
            </dl>
        </div>
        <div class="table-wrap mt-3">
            <table class="tbl">
                <thead><tr><th>#</th><th>Menu</th><th>Kategori</th><th class="num">Skor V</th><th class="w-1/3">Perbandingan skor</th></tr></thead>
                <tbody>
                @foreach ($hasil['ranking'] as $baris)
                    <tr data-flip-id="menu-{{ $baris['menu']->id }}" class="bg-white">
                        <td class="font-display text-lg font-bold {{ $baris['peringkat'] === 1 ? 'text-terakota-600' : 'text-espresso-500' }}">{{ $baris['peringkat'] }}</td>
                        <td class="font-semibold">{{ $baris['menu']->nama }}</td>
                        <td>{{ \App\Models\Menu::KATEGORI[$baris['menu']->kategori] }}</td>
                        <td class="num font-semibold">{{ number_format($baris['skor'], 3, ',', '.') }}</td>
                        <td>
                            <div class="bar-track" aria-hidden="true">
                                <div class="bar {{ $baris['peringkat'] === 1 ? 'bar-top' : '' }}" style="width: {{ round($baris['skor'] * 100, 1) }}%" data-bar></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif
