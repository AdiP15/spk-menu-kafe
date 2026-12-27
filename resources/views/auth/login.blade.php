@extends('layouts.base')
@section('title', 'Masuk')

@section('body')
<main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-10">
    <div data-reveal>
        <h1 class="text-3xl font-bold">Kafe Senja</h1>
        <p class="mt-1 text-espresso-700">Evaluasi menu kafe dengan metode SAW. Masuk untuk melihat peringkat menu.</p>
    </div>

    <form method="POST" action="{{ url('/masuk') }}" class="panel mt-6 space-y-4 p-5" data-reveal novalidate>
        @csrf
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" autocomplete="username" required autofocus
                   value="{{ old('email') }}" placeholder="email@example.com" class="field">
            @error('email')<p class="error-text" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="label">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required class="field">
            @error('password')<p class="error-text" role="alert">{{ $message }}</p>@enderror
        </div>
        <label class="flex min-h-11 items-center gap-2 text-sm">
            <input type="checkbox" name="ingat" value="1" class="size-4 accent-terakota-600"> Ingat saya di perangkat ini
        </label>
        <button class="btn btn-primary w-full">Masuk</button>
    </form>
</main>
@endsection
