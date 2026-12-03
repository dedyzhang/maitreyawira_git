@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/school/keunggulan11.jpg')" title="Lowongan Kerja" subtitle="Ngajar Bersama Kami di Sekolah Maitreyawira Tanjungpinang" />

    {{-- Daftar lowongan (dikelola dari menu Lowongan Kerja di panel admin) --}}
    <section class="bg-mw-mist">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20 lg:py-24">
            @if ($lowongan->isEmpty())
                <div class="flex flex-col items-center rounded-3xl bg-white px-6 py-10 text-center ring-1 ring-mw-navy/8 sm:px-10 sm:py-12">
                    <span class="grid size-14 place-items-center rounded-full bg-mw-sky text-mw-blue sm:size-16">
                        <span class="material-icons-round !text-[28px] sm:!text-[32px]" aria-hidden="true">work_outline</span>
                    </span>
                    <h2 class="mt-5 mw-h3">Belum Ada Lowongan yang Dibuka</h2>
                    <p class="mt-3 max-w-lg text-sm/6 text-mw-navy/70 sm:text-base/7">Informasi lowongan kerja Sekolah Maitreyawira Tanjungpinang akan diumumkan di halaman ini. Untuk pertanyaan, silakan hubungi sekolah.</p>
                    <a href="{{ route('home.kontak') }}" class="btn-gold mt-6 !px-6 !py-3 sm:!text-base">Hubungi Kami</a>
                </div>
            @else
                <h2 class="mw-h3">Lowongan yang Dibuka <span class="text-mw-navy/40">({{ $lowongan->count() }})</span></h2>
                <div class="mt-6 space-y-4 sm:mt-8">
                    @foreach ($lowongan as $item)
                        <article class="rounded-3xl bg-white p-5 ring-1 ring-mw-navy/8 sm:p-7">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-mw-sky px-3 py-1 text-xs font-bold text-mw-blue">{{ $item->sekolah->nama ?? 'Sekolah Maitreyawira Tanjungpinang' }}</span>
                                @if ($item->jenis)
                                    <span class="rounded-full bg-mw-gold-soft px-3 py-1 text-xs font-bold text-amber-900">{{ $item->jenis }}</span>
                                @endif
                            </div>
                            <h3 class="mt-3 text-lg/snug font-extrabold tracking-tight text-mw-navy sm:text-xl/snug">{{ $item->posisi }}</h3>
                            @if ($item->batas_lamaran)
                                <p class="mt-2 flex items-center gap-2 text-sm text-mw-navy/70">
                                    <span class="material-icons-round !text-[18px] text-mw-red" aria-hidden="true">event</span>
                                    Batas lamaran: <strong class="font-semibold text-mw-navy">{{ $item->batas_lamaran->locale('id')->translatedFormat('d F Y') }}</strong>
                                </p>
                            @endif
                            <details class="job-detail group mt-4 border-t border-mw-navy/8 pt-4">
                                <summary class="flex cursor-pointer list-none items-center gap-1 text-sm font-bold text-mw-blue hover:text-mw-navy">
                                    <span class="group-open:hidden">Lihat detail lowongan</span>
                                    <span class="hidden group-open:inline">Sembunyikan detail</span>
                                    <span class="material-icons-round !text-[20px] transition group-open:rotate-180" aria-hidden="true">expand_more</span>
                                </summary>
                                <div class="mw-prose mt-4">{!! $item->deskripsi !!}</div>
                                @if ($item->cara_melamar)
                                    <div class="mt-5 rounded-2xl bg-mw-mist p-4 sm:p-5">
                                        <p class="text-sm font-bold text-mw-navy">Cara Melamar</p>
                                        <p class="mt-1.5 text-sm/6 text-mw-navy/80">{!! nl2br(e($item->cara_melamar)) !!}</p>
                                    </div>
                                @endif
                            </details>
                        </article>
                    @endforeach
                </div>
                <p class="mt-8 text-center text-sm text-mw-navy/70">Ada pertanyaan seputar lowongan? <a href="{{ route('home.kontak') }}" class="font-bold text-mw-blue underline decoration-mw-gold decoration-2 underline-offset-4 hover:text-mw-navy">Hubungi Kami</a></p>
            @endif
        </div>
    </section>

    {{-- Tentang tenaga pendidik (isi dari halaman Keunggulan) --}}
    <x-photo-section title="Tenaga Pendidik yang Kompeten dan Profesional" :photos="[
        ['src' => Vite::asset('resources/images/school/keunggulan5.jpg'), 'pos' => 'object-[60%_50%]'],
        ['src' => Vite::asset('resources/images/school/keunggulan12.jpeg')],
        ['src' => Vite::asset('resources/images/school/keunggulan13.jpeg')],
        ['src' => Vite::asset('resources/images/school/keunggulan1.jpg')],
    ]">
        Sekolah Maitreyawira Tanjungpinang didukung oleh tenaga pendidik yang kompeten dan profesional di bidangnya masing-masing. Para guru tidak hanya memiliki latar belakang pendidikan yang sesuai, tetapi juga terus mengembangkan diri melalui pelatihan, sertifikasi, dan penguasaan metode pembelajaran terkini. Dengan dedikasi dan keahlian yang dimiliki, para guru mampu menciptakan suasana belajar yang inspiratif, membimbing siswa meraih prestasi optimal, serta membentuk karakter yang bajik dan unggul.
    </x-photo-section>
@endsection
