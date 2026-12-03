{{--
    Seksi berjudul + paragraf, diikuti mozaik foto (foto pertama dibuat besar).
    $photos: daftar ['src' => url, 'pos' => kelas object-position opsional].
--}}
@props([
    'title',
    'photos' => [],
    'tone' => 'white',
])
@php
    $bg = ['white' => 'bg-white', 'mist' => 'bg-mw-mist', 'sky' => 'bg-mw-sky'][$tone] ?? 'bg-white';
@endphp
<section {{ $attributes->class([$bg]) }}>
    <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-16">
            <h2 class="mw-h3 lg:col-span-5">{{ $title }}</h2>
            <div class="mw-body lg:col-span-7">{{ $slot }}</div>
        </div>
        @if (count($photos))
            <div class="photo-mosaic mt-10 lg:mt-14">
                @foreach ($photos as $photo)
                    <figure class="photo-mosaic-item">
                        <img src="{{ $photo['src'] }}" class="size-full object-cover {{ $photo['pos'] ?? '' }}" alt="" loading="lazy" />
                    </figure>
                @endforeach
            </div>
        @endif
    </div>
</section>
