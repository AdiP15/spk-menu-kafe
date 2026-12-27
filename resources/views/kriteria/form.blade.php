@extends('layouts.app')
@php $baru = ! $criterion->exists; @endphp
@section('title', $baru ? 'Tambah kriteria' : 'Ubah kriteria')

@section('content')
<h1 class="text-3xl font-bold" data-reveal>{{ $baru ? 'Tambah kriteria' : 'Ubah kriteria' }}</h1>

<form method="POST" action="{{ $baru ? route('kriteria.store') : route('kriteria.update', $criterion) }}" class="panel mt-6 max-w-lg space-y-4 p-5" data-reveal novalidate>
    @csrf
    @unless ($baru) @method('PUT') @endunless
    @include('kriteria._fields')
    <div class="flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kriteria.index') }}" class="btn">Batal</a>
    </div>
</form>
@endsection
