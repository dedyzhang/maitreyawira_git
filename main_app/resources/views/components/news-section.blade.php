{{-- Seksi "Berita sekolah" berisi karosel kartu berita. Dipakai di beranda & profil sekolah. --}}
@props([
    'berita',
    'showBadge' => true,
])
<section {{ $attributes->class(['mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-28']) }}>
    <div class="flex flex-wrap items-end justify-between gap-6">
        <h2 class="title-sentence mw-h2">BERITA SEKOLAH</h2>
        <div class="flex items-center gap-4">
            <a href="{{ route('home.berita') }}" class="text-sm font-semibold text-mw-blue underline sm:text-base decoration-mw-gold decoration-2 underline-offset-4 hover:text-mw-navy">Lihat semua berita</a>
            <div class="news-arrows hidden gap-2 sm:flex"></div>
        </div>
    </div>
    @if ($berita->isEmpty())
        <p class="mt-10 rounded-2xl bg-mw-mist px-6 py-10 text-center text-mw-navy/70">Belum ada berita sekolah.</p>
    @else
        <div class="news-carousel mt-10">
            @foreach ($berita as $item)
                <div class="slide-item h-full px-3">
                    <x-news-card :item="$item" :show-badge="$showBadge" />
                </div>
            @endforeach
        </div>
        <script type="module">
            window.initNewsCarousel(".news-carousel", ".news-arrows");
        </script>
    @endif
</section>
