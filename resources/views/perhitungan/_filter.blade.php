<a href="{{ route('perhitungan') }}" @if (! $kategori) aria-current="true" @endif>Semua</a>
@foreach (\App\Models\Menu::KATEGORI as $nilai => $label)
    <a href="{{ route('perhitungan', ['kategori' => $nilai]) }}" @if ($kategori === $nilai) aria-current="true" @endif>{{ $label }}</a>
@endforeach
