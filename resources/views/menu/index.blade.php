@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3" data-reveal>
    <div>
        <h1 class="text-3xl font-bold">Daftar menu</h1>
        <p class="mt-1 text-espresso-700">{{ $menus->count() }} menu terdaftar.</p>
    </div>
    <a href="{{ route('menu.create') }}" class="btn btn-primary" data-dialog="tambah-menu">Tambah menu</a>
</div>

@if ($menus->isEmpty())
    <div class="panel mt-6 p-5">
        <p class="font-semibold">Belum ada menu.</p>
        <p class="mt-1 text-sm text-espresso-700">Tambahkan menu pertama, lalu isi nilainya pada tiap kriteria.</p>
    </div>
@else
    <div class="table-wrap mt-6" data-reveal>
        <table class="tbl">
            <thead><tr><th>Nama menu</th><th>Kategori</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @foreach ($menus as $menu)
                <tr>
                    <td class="font-semibold">{{ $menu->nama }}</td>
                    <td>{{ \App\Models\Menu::KATEGORI[$menu->kategori] }}</td>
                    <td>
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('menu.edit', $menu) }}" class="btn btn-sm" data-dialog="ubah-menu-{{ $menu->id }}">Ubah</a>
                            <form method="POST" action="{{ route('menu.destroy', $menu) }}" data-confirm="Hapus menu {{ $menu->nama }} beserta seluruh nilainya?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @foreach ($menus as $menu)
        @php $id = 'ubah-menu-'.$menu->id; $aktif = old('_dialog') === $id && $errors->any(); @endphp
        <dialog id="{{ $id }}" class="modal" aria-labelledby="judul-{{ $id }}" @if ($aktif) data-buka @endif>
            <form method="POST" action="{{ route('menu.update', $menu) }}" class="space-y-4 p-5" novalidate>
                @csrf @method('PUT')
                <input type="hidden" name="_dialog" value="{{ $id }}">
                <h2 id="judul-{{ $id }}" class="text-2xl font-bold">Ubah menu</h2>
                @include('menu._fields', ['err' => $aktif ? $errors : new \Illuminate\Support\MessageBag, 'lama' => $aktif, 'pre' => $id.'-'])
                <div class="flex gap-2">
                    <button class="btn btn-primary">Simpan perubahan</button>
                    <button type="button" class="btn" data-tutup>Batal</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endif
@php $idT = 'tambah-menu'; $aktifT = old('_dialog') === $idT && $errors->any(); @endphp
<dialog id="{{ $idT }}" class="modal" aria-labelledby="judul-{{ $idT }}" @if ($aktifT) data-buka @endif>
    <form method="POST" action="{{ route('menu.store') }}" class="space-y-4 p-5" novalidate>
        @csrf
        <input type="hidden" name="_dialog" value="{{ $idT }}">
        <h2 id="judul-{{ $idT }}" class="text-2xl font-bold">Tambah menu</h2>
        @include('menu._fields', ['menu' => new \App\Models\Menu(['kategori' => 'kopi']), 'err' => $aktifT ? $errors : new \Illuminate\Support\MessageBag, 'lama' => $aktifT, 'pre' => $idT.'-'])
        <div class="flex gap-2">
            <button class="btn btn-primary">Simpan dan isi nilai</button>
            <button type="button" class="btn" data-tutup>Batal</button>
        </div>
    </form>
</dialog>
@endsection
