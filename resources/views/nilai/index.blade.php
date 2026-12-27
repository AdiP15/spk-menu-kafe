@extends('layouts.app')
@section('title', 'Nilai menu')

@section('content')
<div data-reveal>
    <h1 class="text-3xl font-bold">Nilai menu per kriteria</h1>
    <p class="mt-1 text-espresso-700">Menu yang nilainya belum lengkap diberi tanda dan tidak ikut dihitung.</p>
</div>

@if ($criteria->isEmpty() || $menus->isEmpty())
    <div class="panel mt-6 p-5">
        <p class="font-semibold">{{ $menus->isEmpty() ? 'Belum ada menu.' : 'Belum ada kriteria.' }}</p>
        <p class="mt-1 text-sm text-espresso-700">Tambahkan {{ $menus->isEmpty() ? 'menu' : 'kriteria' }} terlebih dahulu agar nilai bisa diisi.</p>
        <a href="{{ $menus->isEmpty() ? route('menu.create') : route('kriteria.create') }}" class="btn btn-primary mt-3">Tambah {{ $menus->isEmpty() ? 'menu' : 'kriteria' }}</a>
    </div>
@else
    <div class="table-wrap mt-6" data-reveal>
        <table class="tbl">
            <thead>
                <tr>
                    <th>Menu</th>
                    @foreach ($criteria as $c)<th class="num" title="{{ $c->nama }}">{{ $c->kode }}</th>@endforeach
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($menus as $menu)
                @php
                    $nilai = $menu->scores->pluck('nilai', 'criteria_id');
                    $kurang = $criteria->filter(fn ($c) => ($nilai[$c->id] ?? 0) <= 0)->count();
                @endphp
                <tr>
                    <td><span class="font-semibold">{{ $menu->nama }}</span><br><span class="text-xs text-espresso-500">{{ \App\Models\Menu::KATEGORI[$menu->kategori] }}</span></td>
                    @foreach ($criteria as $c)
                        <td class="num">{{ isset($nilai[$c->id]) ? number_format($nilai[$c->id], 0, ',', '.') : '–' }}</td>
                    @endforeach
                    <td>
                        @if ($kurang === 0)
                            <span class="text-espresso-700">Lengkap</span>
                        @else
                            <span class="inline-block rounded bg-peringatan-bg px-2 py-0.5 text-xs font-semibold text-peringatan-ink">Belum lengkap ({{ $kurang }} kosong)</span>
                        @endif
                    </td>
                    <td class="text-right"><a href="{{ route('nilai.edit', $menu) }}" class="btn btn-sm" data-dialog="nilai-{{ $menu->id }}">Isi nilai</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @foreach ($menus as $menu)
        @php
            $id = 'nilai-'.$menu->id;
            $aktif = old('_dialog') === $id && $errors->any();
            $nilai = $menu->scores->pluck('nilai', 'criteria_id');
        @endphp
        <dialog id="{{ $id }}" class="modal" aria-labelledby="judul-{{ $id }}" @if ($aktif) data-buka @endif>
            <form method="POST" action="{{ route('nilai.update', $menu) }}" class="space-y-4 p-5" novalidate>
                @csrf @method('PUT')
                <input type="hidden" name="_dialog" value="{{ $id }}">
                <div>
                    <h2 id="judul-{{ $id }}" class="text-2xl font-bold">Nilai: {{ $menu->nama }}</h2>
                    <p class="mt-1 text-sm text-espresso-700">Nilai harus lebih dari 0. Kolom yang dikosongkan membuat menu ini belum ikut dihitung.</p>
                </div>
                @include('nilai._fields', ['err' => $aktif ? $errors : new \Illuminate\Support\MessageBag, 'lama' => $aktif, 'pre' => $id.'-'])
                <div class="flex gap-2">
                    <button class="btn btn-primary">Simpan nilai</button>
                    <button type="button" class="btn" data-tutup>Batal</button>
                </div>
            </form>
        </dialog>
    @endforeach
    <p class="mt-3 text-xs text-espresso-500">Kolom: @foreach ($criteria as $c){{ $c->kode }} = {{ $c->nama }}{{ $loop->last ? '.' : '; ' }}@endforeach</p>
@endif
@endsection
