@php $err ??= $errors; $lama ??= true; $pre ??= ''; $v = fn ($k, $d = null) => $lama ? old($k, $d) : $d; @endphp
<div>
    <label for="{{ $pre }}kode" class="label">Kode</label>
    <input id="{{ $pre }}kode" name="kode" required maxlength="10" value="{{ $v('kode', $criterion->kode) }}" placeholder="C6" class="field">
    @if ($err->has('kode'))<p class="error-text" role="alert">{{ $err->first('kode') }}</p>@endif
</div>
<div>
    <label for="{{ $pre }}nama" class="label">Nama kriteria</label>
    <input id="{{ $pre }}nama" name="nama" required maxlength="150" value="{{ $v('nama', $criterion->nama) }}" class="field">
    @if ($err->has('nama'))<p class="error-text" role="alert">{{ $err->first('nama') }}</p>@endif
</div>
<div>
    <label for="{{ $pre }}jenis" class="label">Jenis</label>
    <select id="{{ $pre }}jenis" name="jenis" required class="field">
        <option value="benefit" @selected($v('jenis', $criterion->jenis) === 'benefit')>Benefit (makin besar makin baik)</option>
        <option value="cost" @selected($v('jenis', $criterion->jenis) === 'cost')>Cost (makin kecil makin baik)</option>
    </select>
    @if ($err->has('jenis'))<p class="error-text" role="alert">{{ $err->first('jenis') }}</p>@endif
</div>
<div>
    <label for="{{ $pre }}bobot" class="label">Bobot (%)</label>
    <input id="{{ $pre }}bobot" name="bobot" type="number" step="0.01" min="0.01" max="100" required inputmode="decimal"
           value="{{ $v('bobot', $criterion->bobot !== null ? (float) $criterion->bobot : '') }}" class="field">
    @if ($err->has('bobot'))<p class="error-text" role="alert">{{ $err->first('bobot') }}</p>@endif
</div>
