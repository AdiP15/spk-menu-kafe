@php $err ??= $errors; $lama ??= true; $pre ??= ''; @endphp
@foreach ($criteria as $c)
    <div>
        <label for="{{ $pre }}nilai-{{ $c->id }}" class="label">{{ $c->kode }} · {{ $c->nama }} <span class="font-normal text-espresso-500">({{ $c->jenis }})</span></label>
        <input id="{{ $pre }}nilai-{{ $c->id }}" name="nilai[{{ $c->id }}]" type="number" step="any" min="0.01" inputmode="decimal"
               value="{{ $lama ? old('nilai.'.$c->id, isset($nilai[$c->id]) ? (float) $nilai[$c->id] : '') : (isset($nilai[$c->id]) ? (float) $nilai[$c->id] : '') }}" class="field">
        @if ($err->has('nilai.'.$c->id))<p class="error-text" role="alert">{{ $err->first('nilai.'.$c->id) }}</p>@endif
    </div>
@endforeach
