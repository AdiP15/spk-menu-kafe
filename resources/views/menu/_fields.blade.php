@php $err ??= $errors; $lama ??= true; $pre ??= ''; @endphp
<div>
    <label for="{{ $pre }}nama" class="label">Nama menu</label>
    <input id="{{ $pre }}nama" name="nama" required maxlength="100" value="{{ $lama ? old('nama', $menu->nama) : $menu->nama }}" class="field">
    @if ($err->has('nama'))<p class="error-text" role="alert">{{ $err->first('nama') }}</p>@endif
</div>
<div>
    <label for="{{ $pre }}kategori" class="label">Kategori</label>
    <select id="{{ $pre }}kategori" name="kategori" required class="field">
        @foreach (\App\Models\Menu::KATEGORI as $nilai => $label)
            <option value="{{ $nilai }}" @selected(($lama ? old('kategori', $menu->kategori) : $menu->kategori) === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @if ($err->has('kategori'))<p class="error-text" role="alert">{{ $err->first('kategori') }}</p>@endif
</div>
