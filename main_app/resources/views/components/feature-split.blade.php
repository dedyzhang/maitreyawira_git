{{-- Blok teks + satu foto berdampingan. reverse=true menaruh foto di kiri (desktop). --}}
@props([
    'image',
    'title',
    'reverse' => false,
    'tone' => 'white',
])
@php
    $bg = ['white' => 'bg-white', 'mist' => 'bg-mw-mist', 'sky' => 'bg-mw-sky'][$tone] ?? 'bg-white';
@endphp
<section {{ $attributes->class([$bg]) }}>
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-6 py-12 sm:gap-10 sm:py-16 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">
        <div @class(['lg:order-2' => $reverse])>
            <h2 class="mw-h3">{{ $title }}</h2>
            <div class="mw-body mt-4 sm:mt-5">{{ $slot }}</div>
        </div>
        <div @class(['lg:order-1' => $reverse])>
            <img src="{{ $image }}" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-[0_30px_60px_-34px_rgb(10_37_88/0.55)]" alt="" loading="lazy" />
        </div>
    </div>
</section>
