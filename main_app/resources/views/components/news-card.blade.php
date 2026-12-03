{{-- Kartu berita: dipakai di beranda, halaman berita, dan profil sekolah --}}
@props([
    'item',
    'limit' => 200,
    'showBadge' => true,
])
@php
    $isiBerita = strip_tags($item->isi);
    $isiBerita = Str::limit($isiBerita, $limit, '...');
@endphp
<article {{ $attributes->class(['group flex h-full flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-mw-navy/10 transition hover:shadow-[0_24px_50px_-28px_rgb(10_37_88/0.5)]']) }}>
    <a href="{{ route('home.berita.show', $item->uuid) }}" class="relative block aspect-[16/10] overflow-hidden bg-mw-mist" tabindex="-1">
        <img class="size-full object-cover transition duration-500 group-hover:scale-[1.04]" src="{{ asset('storage/berita/'.$item->gambar) }}" alt="" onerror="this.onerror=null;this.src='{{ Vite::asset('resources/images/no_image.jpg') }}'">
        @if ($showBadge && $item->sekolah)
            <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-mw-navy shadow-sm">{{ $item->sekolah->kode }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col px-5 pt-4 pb-5 sm:px-6 sm:pt-5 sm:pb-6">
        <h3 class="text-base/snug font-bold text-mw-navy sm:text-lg/snug">
            <a href="{{ route('home.berita.show', $item->uuid) }}" class="hover:text-mw-blue">{{ Str::limit($item->judul, 50, '...') }}</a>
        </h3>
        <div class="mt-2 mb-5 line-clamp-3 text-sm/6 text-mw-navy/70 sm:mt-3 sm:mb-6 sm:text-[15px]/6">{!! $isiBerita !!}</div>
        <div class="mt-auto flex items-center justify-between gap-3 border-t border-mw-navy/8 pt-4">
            <p class="text-xs font-semibold text-mw-navy/60 sm:text-sm">{{ date('d F Y', strtotime($item->tanggal)) }}</p>
            <a href="{{ route('home.berita.show', $item->uuid) }}" class="btn-gold">Learn More</a>
        </div>
    </div>
</article>
