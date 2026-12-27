@extends('layouts.app')
@section('title', 'Kriteria')

@php
    $fmt = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $valid = $criteria->isNotEmpty() && abs($total - 100) < 0.001;
@endphp

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3" data-reveal>
    <div>
        <h1 class="text-3xl font-bold">Kriteria penilaian</h1>
        <p class="mt-1 text-espresso-700">Benefit: makin besar makin baik. Cost: makin kecil makin baik.</p>
    </div>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary" data-dialog="tambah-kriteria">Tambah kriteria</a>
</div>

<div class="mt-5" data-reveal>
    @if ($criteria->isEmpty())
        <div class="notice notice-warn" role="alert">Belum ada kriteria. Peringkat belum bisa dihitung.</div>
    @elseif (! $valid)
        <div class="notice notice-warn" role="alert">
            Total bobot saat ini <strong>{{ $fmt($total) }}%</strong>; harus tepat 100%
            (@if ($total < 100) kurang {{ $fmt(100 - $total) }}% @else lebih {{ $fmt($total - 100) }}% @endif).
            Peringkat tidak dihitung sampai bobot diperbaiki.
        </div>
    @else
        <div class="notice notice-ok">Total bobot 100%. Peringkat siap dihitung.</div>
    @endif
</div>

@if ($criteria->isNotEmpty())
<div class="table-wrap mt-5" data-reveal>
    <table class="tbl">
        <thead><tr><th>Kode</th><th>Nama kriteria</th><th>Jenis</th><th class="num">Bobot</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @foreach ($criteria as $c)
            <tr>
                <td class="font-semibold">{{ $c->kode }}</td>
                <td>{{ $c->nama }}</td>
                <td>{{ $c->jenis === 'benefit' ? 'Benefit' : 'Cost' }}</td>
                <td class="num">{{ $fmt($c->bobot) }}%</td>
                <td>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('kriteria.edit', $c) }}" class="btn btn-sm" data-dialog="ubah-kriteria-{{ $c->id }}">Ubah</a>
                        <form method="POST" action="{{ route('kriteria.destroy', $c) }}" data-confirm="Hapus kriteria {{ $c->kode }} beserta seluruh nilainya?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="3" class="px-3 py-2.5 text-right font-semibold">Total bobot</td><td class="num px-3 py-2.5 font-bold">{{ $fmt($total) }}%</td><td></td></tr>
        </tfoot>
    </table>
</div>
    @foreach ($criteria as $c)
        @php $id = 'ubah-kriteria-'.$c->id; $aktif = old('_dialog') === $id && $errors->any(); @endphp
        <dialog id="{{ $id }}" class="modal" aria-labelledby="judul-{{ $id }}" @if ($aktif) data-buka @endif>
            <form method="POST" action="{{ route('kriteria.update', $c) }}" class="space-y-4 p-5" novalidate>
                @csrf @method('PUT')
                <input type="hidden" name="_dialog" value="{{ $id }}">
                <h2 id="judul-{{ $id }}" class="text-2xl font-bold">Ubah kriteria {{ $c->kode }}</h2>
                @include('kriteria._fields', ['criterion' => $c, 'err' => $aktif ? $errors : new \Illuminate\Support\MessageBag, 'lama' => $aktif, 'pre' => $id.'-'])
                <div class="flex gap-2">
                    <button class="btn btn-primary">Simpan perubahan</button>
                    <button type="button" class="btn" data-tutup>Batal</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endif
@php $idT = 'tambah-kriteria'; $aktifT = old('_dialog') === $idT && $errors->any(); @endphp
<dialog id="{{ $idT }}" class="modal" aria-labelledby="judul-{{ $idT }}" @if ($aktifT) data-buka @endif>
    <form method="POST" action="{{ route('kriteria.store') }}" class="space-y-4 p-5" novalidate>
        @csrf
        <input type="hidden" name="_dialog" value="{{ $idT }}">
        <h2 id="judul-{{ $idT }}" class="text-2xl font-bold">Tambah kriteria</h2>
        @include('kriteria._fields', ['criterion' => new \App\Models\Criterion(['jenis' => 'benefit']), 'err' => $aktifT ? $errors : new \Illuminate\Support\MessageBag, 'lama' => $aktifT, 'pre' => $idT.'-'])
        <div class="flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <button type="button" class="btn" data-tutup>Batal</button>
        </div>
    </form>
</dialog>
@endsection
