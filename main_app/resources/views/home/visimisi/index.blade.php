@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/visimisi.jpg')" title="Visi dan Misi" subtitle="Visi dan Misi Sekolah Maitreyawira Tanjungpinang" />

    {{-- Visi --}}
    <section class="relative overflow-hidden">
        <div class="mx-auto max-w-5xl px-6 py-14 sm:py-20 text-center lg:px-8 lg:py-28">
            <p class="text-sm font-semibold text-mw-blue sm:text-lg md:text-xl">Visi Sekolah Maitreyawira</p>
            <h2 class="mx-auto mt-5 max-w-4xl mw-display sm:mt-6">
                Memancarkan Keindahan Kodruti Manusia demi terwujudnya Dunia Satu Keluarga
            </h2>
            <p class="mt-5 text-base/relaxed text-mw-navy/60 sm:mt-8 sm:text-xl/relaxed md:text-2xl/relaxed" lang="zh">以展现人之美来实现世界一家</p>
        </div>
    </section>

    {{-- Misi --}}
    <section class="bg-mw-mist">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16 lg:px-8 lg:py-24">
            <div class="lg:col-span-7">
                <h2 class="mw-h3">Misi Sekolah Maitreyawira</h2>
                <ul class="mt-6 space-y-5 sm:mt-8 sm:space-y-6">
                    @foreach ([
                        ['Membentuk peserta didik yang memiliki budaya mengasihi alam semesta ', '造就拥有热爱大自然文化的学生'],
                        ['Membangun peserta didik agar menghormati Kemuliaan Hidup semua Makhluk', '建设拥有尊敬一切生命尊严文明的学生'],
                        ['Mendidik peserta didik agar meyakini harkat hidup manusia adalah tak ternilai', '教育学生拥有肯定自己人本身的价值是物价的价值观'],
                        ['Membimbing peserta didik agar memiliki moralitas Dunia Satu Keluarga', '培意学生拥有世界一家的道德观'],
                    ] as [$misi, $misiZh])
                        <li class="flex gap-4">
                            <svg class="mt-1 size-5 shrink-0 text-mw-gold sm:size-6" viewBox="0 0 20 20" fill="currentColor" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true"><path d="M10 1.5l2.6 5.6 6.1.6-4.6 4.1 1.3 6L10 14.7l-5.4 3.1 1.3-6L1.3 7.7l6.1-.6z"/></svg>
                            <div>
                                <p class="text-[15px]/7 font-semibold text-mw-navy sm:text-lg/8">{{ $misi }}</p>
                                <p class="mt-1 text-sm/6 text-mw-navy/60 sm:text-base/7" lang="zh">{{ $misiZh }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-5">
                <img src="{{ Vite::asset('resources/images/school/visimisi2.jpg') }}" class="aspect-[4/5] w-full rounded-3xl object-cover shadow-[0_30px_60px_-34px_rgb(10_37_88/0.55)]" alt="" loading="lazy">
            </div>
        </div>
    </section>

    {{-- Motto --}}
    <x-motto-band />
@endsection
