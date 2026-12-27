@extends('layouts.app')
@php $baru = ! $menu->exists; @endphp
@section('title', $baru ? 'Tambah menu' : 'Ubah menu')

@section('content')
<h1 class="text-3xl font-bold" data-reveal>{{ $baru ? 'Tambah menu' : 'Ubah menu' }}</h1>

<form method="POST" action="{{ $baru ? route('menu.store') : route('menu.update', $menu) }}" class="panel mt-6 max-w-lg space-y-4 p-5" data-reveal novalidate>
    @csrf
    @unless ($baru) @method('PUT') @endunless
    @include('menu._fields')
    <div class="flex gap-2">
        <button class="btn btn-primary">{{ $baru ? 'Simpan dan isi nilai' : 'Simpan perubahan' }}</button>
        <a href="{{ route('menu.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
