{{--
    Kolom isian (input / textarea) dengan label & pesan error.
    Dipakai formulir SPMB publik dan form di panel admin.

    - value     : nilai awal (mis. data saat edit); old() tetap diutamakan.
    - pesan     : null  = "Kolom ini wajib diisi." (teks formulir SPMB)
                  'server' = pesan validasi dari server
                  teks lain = ditampilkan apa adanya
    - hint      : keterangan kecil di bawah kolom.
    - Atribut lain (maxlength, readonly, disabled, autocomplete, rows, dll.) diteruskan ke kolomnya.
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'mask' => false,
    'span' => false,
    'id' => null,
    'value' => null,
    'pesan' => null,
    'hint' => null,
    'wrapperClass' => '',
])
@php
    $id = $id ?? $name;
    $hasError = $errors->has($name);
    $teksError = $pesan === 'server' ? $errors->first($name) : ($pesan ?? 'Kolom ini wajib diisi.');
@endphp
<div @class(['form-group', 'md:col-span-2' => $span, $wrapperClass => $wrapperClass])>
    <label for="{{ $id }}" @class(['spmb-label', 'is-error' => $hasError])>{{ $label }}@if ($required) <span class="text-mw-red">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" id="{{ $id }}" {{ $attributes->merge(['rows' => 3])->class(['spmb-input', 'is-error' => $hasError]) }} placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" {{ $attributes->class(['spmb-input', 'mask-phone' => $mask, 'is-error' => $hasError]) }} placeholder="{{ $placeholder }}" value="{{ old($name, $value) }}" />
    @endif
    @if ($hint)
        <p class="mt-1.5 text-[13px] text-mw-navy/55">{{ $hint }}</p>
    @endif
    @if ($hasError)
        <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $teksError }}</p>
    @endif
</div>
