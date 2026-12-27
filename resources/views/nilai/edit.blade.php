@extends('layouts.app')
@section('title', 'Nilai '.$menu->nama)

@section('content')
<div data-reveal>
    <h1 class="text-3xl font-bold">Nilai: {{ $menu->nama }}</h1>
    <p class="mt-1 text-espresso-700">{{ \App\Models\Menu::KATEGORI[$menu->kategori] }}. Nilai harus lebih dari 0. Kolom yang dikosongkan membuat menu ini belum ikut dihitung.</p>
</div>

@if ($criteria->isEmpty())
    <div class="notice notice-warn mt-6">Belum ada kriteria. <a href="{{ route('kriteria.create') }}" class="font-semibold underline">Tambah kriteria</a> dulu.</div>
@else
<form method="POST" action="{{ route('nilai.update', $menu) }}" class="panel mt-6 max-w-lg space-y-4 p-5" data-reveal novalidate>
    @csrf @method('PUT')
    @include('nilai._fields')
    <div class="flex gap-2">
        <button class="btn btn-primary">Simpan nilai</button>
        <a href="{{ route('nilai.index') }}" class="btn">Batal</a>
    </div>
</form>
@endif
@endsection
