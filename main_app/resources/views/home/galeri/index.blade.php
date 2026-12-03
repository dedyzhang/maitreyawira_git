@extends('layouts.mainhome')

@section('container')
    @php
        // Foto sekolah yang sudah ada di resources/images (foto ganda tidak dimasukkan dua kali)
        $kategori = [
            'kegiatan' => 'Kegiatan',
            'prestasi' => 'Prestasi',
            'fasilitas' => 'Fasilitas',
            'unit' => 'Unit Sekolah',
        ];
        $daftarFoto = [
            ['slider/home-slideshow1.jpg', 'kegiatan'],
            ['slider/home-slideshow2.jpg', 'kegiatan'],
            ['slider/home-slideshow3.jpeg', 'kegiatan'],
            ['slider/home-slideshow4.jpg', 'kegiatan'],
            ['slider/home-slideshow5.jpg', 'kegiatan'],
            ['header/visimisi.jpg', 'kegiatan'],
            ['school/visimisi2.jpg', 'kegiatan'],
            ['school/keunggulan1.jpg', 'kegiatan'],
            ['school/keunggulan2.jpeg', 'kegiatan'],
            ['school/keunggulan3.jpeg', 'kegiatan'],
            ['school/keunggulan4.jpg', 'kegiatan'],
            ['school/keunggulan5.jpg', 'kegiatan'],
            ['school/keunggulan6.jpg', 'kegiatan'],
            ['school/keunggulan7.jpg', 'kegiatan'],
            ['school/keunggulan8.jpg', 'kegiatan'],
            ['school/keunggulan9.jpg', 'kegiatan'],
            ['school/keunggulan10.jpeg', 'kegiatan'],
            ['school/keunggulan11.jpg', 'kegiatan'],
            ['school/keunggulan12.jpeg', 'kegiatan'],
            ['school/keunggulan13.jpeg', 'kegiatan'],
            ['school/pencapaian1.jpg', 'prestasi'],
            ['school/pencapaian2.jpeg', 'prestasi'],
            ['school/pencapaian3.jpeg', 'prestasi'],
            ['school/pencapaian4.jpg', 'prestasi'],
            ['school/pencapaian5.jpg', 'prestasi'],
            ['school/pencapaian6.jpg', 'prestasi'],
            ['school/pencapaian7.jpeg', 'prestasi'],
            ['school/pencapaian8.jpg', 'prestasi'],
            ['smp.jpg', 'fasilitas'],
            ['school/fasilitas3.2.jpg', 'fasilitas'],
            ['school/fasilitas3.1.jpg', 'fasilitas'],
            ['school/fasilitas3.jpg', 'fasilitas'],
            ['school/fasilitas4.jpeg', 'fasilitas'],
            ['school/fasilitas4.jpg', 'fasilitas'],
            ['school/fasilitas1.jpg', 'fasilitas'],
            ['school/fasilitas2.jpg', 'fasilitas'],
            ['school/fasilitas3.jpeg', 'fasilitas'],
            ['profile/kbtk.jpeg', 'unit'],
            ['profile/kbtkbc.jpg', 'unit'],
            ['profile/sd.jpg', 'unit'],
            ['profile/sdbc.jpeg', 'unit'],
            ['profile/smk.jpg', 'unit'],
        ];
        $foto = collect($daftarFoto)->map(function ($f) {
            $path = 'resources/images/'.$f[0];
            $ukuran = @getimagesize(base_path($path)) ?: [4, 3];
            return ['src' => Vite::asset($path), 'kategori' => $f[1], 'w' => $ukuran[0], 'h' => $ukuran[1]];
        });
    @endphp

    <x-page-banner :image="Vite::asset('resources/images/slider/home-slideshow4.jpg')" title="Galeri" subtitle="Galeri Foto Sekolah Maitreyawira Tanjungpinang" />

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
        {{-- Filter kategori --}}
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori foto">
            <button type="button" class="gallery-filter" data-filter="semua" aria-pressed="true">Semua <span>{{ $foto->count() }}</span></button>
            @foreach ($kategori as $kunci => $nama)
                <button type="button" class="gallery-filter" data-filter="{{ $kunci }}" aria-pressed="false">{{ $nama }} <span>{{ $foto->where('kategori', $kunci)->count() }}</span></button>
            @endforeach
        </div>

        {{-- Foto (susunan masonry) --}}
        <div class="mt-8 columns-2 gap-3 sm:columns-3 sm:gap-4 lg:columns-4">
            @foreach ($foto as $i => $f)
                <button type="button" class="gallery-item group relative mb-3 block w-full overflow-hidden rounded-2xl bg-mw-mist sm:mb-4" data-kategori="{{ $f['kategori'] }}" data-label="{{ $kategori[$f['kategori']] }}" data-src="{{ $f['src'] }}" aria-label="Lihat foto {{ $kategori[$f['kategori']] }} {{ $i + 1 }}">
                    <img src="{{ $f['src'] }}" width="{{ $f['w'] }}" height="{{ $f['h'] }}" class="block h-auto w-full transition duration-500 group-hover:scale-[1.04]" alt="" loading="lazy" decoding="async">
                    <span class="pointer-events-none absolute inset-0 bg-mw-navy/0 transition group-hover:bg-mw-navy/15"></span>
                </button>
            @endforeach
        </div>
    </section>

    {{-- Tampilan foto besar --}}
    <div id="gallery-lightbox" class="fixed inset-0 z-[60] hidden flex-col bg-[#061434]/95" role="dialog" aria-modal="true" aria-label="Foto galeri">
        <div class="flex items-center justify-between px-4 py-3 text-white sm:px-6">
            <p class="text-sm font-semibold"><span id="lightbox-label"></span> <span class="text-white/60" id="lightbox-count"></span></p>
            <button type="button" id="lightbox-close" class="grid size-11 place-items-center rounded-full text-white hover:bg-white/10" aria-label="Tutup">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div class="relative flex min-h-0 flex-1 items-center justify-center px-2 pb-6 sm:px-20">
            <img id="lightbox-img" src="" alt="" class="max-h-full max-w-full rounded-xl object-contain">
            <button type="button" id="lightbox-prev" class="hero-arrow absolute left-3 top-1/2 -translate-y-1/2 sm:left-6" aria-label="Foto sebelumnya">
                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 15L7.5 10l5-5"/></svg>
            </button>
            <button type="button" id="lightbox-next" class="hero-arrow absolute right-3 top-1/2 -translate-y-1/2 sm:right-6" aria-label="Foto berikutnya">
                <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.5 15l5-5-5-5"/></svg>
            </button>
        </div>
    </div>

    <script type="module">
        const items = [...document.querySelectorAll('.gallery-item')];
        const filters = [...document.querySelectorAll('.gallery-filter')];
        const box = document.getElementById('gallery-lightbox');
        const img = document.getElementById('lightbox-img');
        const label = document.getElementById('lightbox-label');
        const count = document.getElementById('lightbox-count');
        let visible = items;
        let current = 0;
        let lastFocus = null;

        // Filter kategori
        filters.forEach((btn) => btn.addEventListener('click', () => {
            const f = btn.dataset.filter;
            filters.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
            items.forEach((it) => { it.hidden = !(f === 'semua' || it.dataset.kategori === f); });
            visible = items.filter((it) => !it.hidden);
        }));

        // Lightbox
        function show(i) {
            current = (i + visible.length) % visible.length;
            const it = visible[current];
            img.src = it.dataset.src;
            label.textContent = it.dataset.label;
            count.textContent = (current + 1) + ' / ' + visible.length;
        }
        function open(it) {
            lastFocus = it;
            show(visible.indexOf(it));
            box.classList.remove('hidden');
            box.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            document.getElementById('lightbox-close').focus();
        }
        function close() {
            box.classList.add('hidden');
            box.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            img.src = '';
            if (lastFocus) lastFocus.focus();
        }
        items.forEach((it) => it.addEventListener('click', () => open(it)));
        document.getElementById('lightbox-close').addEventListener('click', close);
        document.getElementById('lightbox-prev').addEventListener('click', () => show(current - 1));
        document.getElementById('lightbox-next').addEventListener('click', () => show(current + 1));
        box.addEventListener('click', (e) => { if (e.target === box || e.target === box.children[1]) close(); });
        document.addEventListener('keydown', (e) => {
            if (box.classList.contains('hidden')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') show(current - 1);
            if (e.key === 'ArrowRight') show(current + 1);
        });
        // Geser (swipe) di HP
        let startX = null;
        box.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        box.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
            startX = null;
        });
    </script>
@endsection
