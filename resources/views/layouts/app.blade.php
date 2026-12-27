@extends('layouts.base')

@php
    $nav = [
        ['dashboard', 'Ringkasan', 'dashboard'],
        ['menu.index', 'Menu', 'menu*'],
        ['kriteria.index', 'Kriteria', 'kriteria*'],
        ['nilai.index', 'Nilai', 'nilai*'],
        ['perhitungan', 'Perhitungan', 'perhitungan'],
    ];
@endphp

@section('body')
    <a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Lewati ke isi</a>

    <header class="no-print fixed inset-x-0 top-3 z-40 px-3 sm:px-4">
        <div class="kaca mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 rounded-xl px-3 py-1 sm:px-4">
            <a href="{{ route('dashboard') }}" class="font-display text-xl font-bold text-espresso-900">Kafe Senja</a>

            <button type="button" class="btn btn-sm md:hidden" data-nav-toggle aria-expanded="false" aria-controls="nav-utama">Menu navigasi</button>

            <div id="nav-utama" data-nav-panel class="hidden w-full flex-col gap-2 pb-2 md:flex md:w-auto md:flex-1 md:flex-row md:items-center md:justify-between md:pb-0">
                <nav aria-label="Utama" class="flex flex-col md:ml-6 md:flex-row md:gap-1">
                    @foreach ($nav as [$rute, $label, $pola])
                        @php $aktif = request()->routeIs($pola); @endphp
                        <a href="{{ route($rute) }}"
                           @if ($aktif) aria-current="page" @endif
                           class="flex min-h-11 items-center border-b-2 px-3 text-sm {{ $aktif ? 'border-terakota-600 font-bold text-espresso-900' : 'border-transparent font-medium text-espresso-700 hover:border-krem-300' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-3">
                    @csrf
                    <span class="text-sm text-espresso-500">{{ auth()->user()->name }}</span>
                    <button class="btn btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main id="isi" class="mx-auto max-w-6xl px-4 pb-8 pt-24 sm:px-6">
        @if (session('status'))
            <div class="notice notice-ok mb-6" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="no-print mx-auto max-w-6xl px-4 pb-8 text-xs text-espresso-500 sm:px-6">
        Kafe Senja adalah kafe fiktif; seluruh data pada aplikasi ini adalah simulasi untuk tugas akhir mata kuliah Sistem Pendukung Keputusan.
    </footer>
@endsection
