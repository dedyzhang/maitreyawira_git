{{--
    Blob warna (liquid-*.svg) di atas medali bundar putih, dengan ikon Material di tengah.
    File SVG blob punya latar putih bawaan, jadi medali putih menyamarkannya di latar berwarna.
--}}
@props([
    'color' => 'yellow',
    'icon',
    'iconSize' => '!text-[26px] sm:!text-[44px] lg:!text-[56px]',
])
<div {{ $attributes->class(['logo-place relative grid size-20 shrink-0 place-items-center rounded-full bg-white shadow-[0_18px_40px_-18px_rgb(4_16_48/0.6)] hover:animate-[jello_1s] sm:size-32 lg:size-44']) }}>
    <img class="w-12 sm:w-[5.5rem] lg:w-28" src="{{ Vite::asset('resources/images/Icon/liquid-'.$color.'.svg') }}" alt="" />
    <i class="material-icons-outlined absolute left-[50%] top-[50%] -translate-[50%] text-white {{ $iconSize }}" aria-hidden="true">{{ $icon }}</i>
</div>
