{{--
    Banner foto di bagian atas halaman publik.
    Header menjadi transparan di atas banner ini (#first-div.header-besar).
--}}
@props([
    'image',
    'title',
    'subtitle' => null,
    'imgClass' => '',
    'size' => 'md',
])
<div id="first-div" {{ $attributes->class(['page-banner header-besar', 'page-banner-lg' => $size === 'lg']) }}>
    <img class="page-banner-img {{ $imgClass }}" src="{{ $image }}" alt="" />
    <div class="page-banner-scrim"></div>
    <div class="page-banner-content">
        <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
            {{ $before ?? '' }}
            <h1 class="page-banner-title">{{ $title }}</h1>
            @if ($subtitle)
                <p class="page-banner-subtitle">{{ $subtitle }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
