@if (! $hasil['bobotValid'])
    <div class="notice notice-warn" role="alert">
        @if ($hasil['criteria']->isEmpty())
            Belum ada kriteria, jadi peringkat belum bisa dihitung. <a href="{{ route('kriteria.create') }}" class="font-semibold underline">Tambah kriteria</a>.
        @else
            Total bobot kriteria saat ini <strong>{{ rtrim(rtrim(number_format($hasil['totalBobot'], 2, ',', '.'), '0'), ',') }}%</strong>, bukan 100%.
            Peringkat tidak dihitung sampai bobot diperbaiki. <a href="{{ route('kriteria.index') }}" class="font-semibold underline">Atur bobot</a>.
        @endif
    </div>
@endif
