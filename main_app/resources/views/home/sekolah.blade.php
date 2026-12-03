@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/fasilitas.jpg')" title="Sekolah" subtitle="Sekolah-Sekolah Maitreyawira Tanjungpinang" />

    @php
        $daftarSekolah = [
            ['kode' => 'kbtk',   'level' => 'KB/TK', 'tone' => 'tone-kbtk', 'nama' => 'KBTK Maitreyawira Tanjungpinang'],
            ['kode' => 'kbtkbc', 'level' => 'KB/TK', 'tone' => 'tone-kbtk', 'nama' => 'KBTK Maitreyawira Bintan Center'],
            ['kode' => 'sd',     'level' => 'SD',    'tone' => 'tone-sd',   'nama' => 'SD Maitreyawira Tanjungpinang'],
            ['kode' => 'sdbc',   'level' => 'SD',    'tone' => 'tone-sd',   'nama' => 'SD Maitreyawira Bintan Center'],
            ['kode' => 'smp',    'level' => 'SMP',   'tone' => 'tone-smp',  'nama' => 'SMP Maitreyawira Tanjungpinang'],
            ['kode' => 'smpbc',  'level' => 'SMP',   'tone' => 'tone-smp',  'nama' => 'SMP Maitreyawira Bintan Center'],
            ['kode' => 'sma',    'level' => 'SMA',   'tone' => 'tone-sma',  'nama' => 'SMA Maitreyawira Tanjungpinang'],
            ['kode' => 'smk',    'level' => 'SMK',   'tone' => 'tone-smk',  'nama' => 'SMK Maitreyawira Bintan Center'],
        ];
    @endphp
    <section class="bg-mw-mist">
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:gap-5">
                @foreach ($daftarSekolah as $s)
                    <a href="{{ route('home.profile', $s['kode']) }}" class="school-tile {{ $s['tone'] }} group">
                        <div class="flex items-start justify-between gap-4">
                            <span class="school-level" aria-hidden="true">{{ $s['level'] }}</span>
                            <img class="size-8 sm:size-12" src="{{ Vite::asset('resources/images/logo.png') }}" alt="" />
                        </div>
                        <div>
                            <p class="text-sm/snug font-bold text-mw-navy sm:text-lg/snug">{{ $s['nama'] }}</p>
                            <span class="mt-3 inline-block text-xs font-bold sm:mt-4 sm:text-sm text-mw-blue underline decoration-mw-gold decoration-2 underline-offset-4 group-hover:text-mw-navy">Klik Untuk Mengunjungi Website</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
