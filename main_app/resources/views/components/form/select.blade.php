{{--
    Pilihan (select). $options: [nilai => teks tampilan].
    value / pesan / hint sama seperti x-form.field. Atribut lain diteruskan ke <select>.
--}}
@props([
    'name',
    'label',
    'options' => [],
    'required' => false,
    'id' => null,
    'value' => null,
    'pesan' => null,
    'hint' => null,
    'kosong' => 'Pilih salah satu',
    'wrapperClass' => '',
])
@php
    $id = $id ?? $name;
    $hasError = $errors->has($name);
    $teksError = $pesan === 'server' ? $errors->first($name) : ($pesan ?? 'Kolom ini wajib diisi.');
    $terpilih = old($name, $value);
@endphp
<div @class(['form-group', $wrapperClass => $wrapperClass])>
    <label for="{{ $id }}" @class(['spmb-label', 'is-error' => $hasError])>{{ $label }}@if ($required) <span class="text-mw-red">*</span>@endif</label>
    <select name="{{ $name }}" id="{{ $id }}" {{ $attributes->class(['spmb-input', 'is-error' => $hasError]) }}>
        @if ($kosong !== false)
            <option value="">{{ $kosong }}</option>
        @endif
        @foreach ($options as $nilai => $text)
            <option value="{{ $nilai }}" @if ($terpilih == $nilai && $terpilih !== null && $terpilih !== '') selected @endif>{{ $text }}</option>
        @endforeach
    </select>
    @if ($hint)
        <p class="mt-1.5 text-[13px] text-mw-navy/55">{{ $hint }}</p>
    @endif
    @if ($hasError)
        <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $teksError }}</p>
    @endif
</div>
