@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/spmb.png')" img-class="background-horizontalscroll" :title="'SPMB '.$sekolah->kode" subtitle="Sistem Penerimaan Siswa Baru" />

    <section class="bg-mw-mist">
        <div class="mx-auto max-w-4xl px-4 py-14 sm:py-20 sm:px-6 lg:px-8 lg:py-24">
            <h2 class="mw-h3 text-center">Informasi Tentang SPMB {{$sekolah->kode}}</h2>
            <div class="informasi mw-prose mt-10 rounded-3xl bg-white px-5 py-10 shadow-[0_30px_60px_-40px_rgb(10_37_88/0.5)] ring-1 ring-mw-navy/8 sm:px-10 sm:py-12">
                {!! $isi !!}
            </div>
        </div>
    </section>

    @if ($status == 'online')
        <section class="bg-mw-mist px-4 pb-14 sm:pb-20 sm:px-6 lg:px-8 lg:pb-24">
            <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-mw-blue px-5 py-10 text-center text-white sm:px-12 sm:py-14">
                <x-logo-stars class="pointer-events-none absolute -right-8 -top-6 w-56 opacity-80" />
                <h4 class="relative mx-auto max-w-2xl mw-h3 text-white">Berminat Sekolah di {{$sekolah->nama}} ?</h4>
                <div class="relative mt-10 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('home.spmb.daftar',strtolower($sekolah->kode)) }}" class="btn-gold !px-6 !py-3.5 sm:!text-base">
                        Klik Disini Untuk Mendaftar
                    </a>
                    <a href="{{ route('home.spmb.status',strtolower($sekolah->kode)) }}" class="inline-flex items-center justify-center rounded-full border-[1.5px] border-white/70 px-6 py-3.5 text-sm font-bold text-white sm:text-base transition hover:bg-white hover:text-mw-navy">
                        Klik Disini Untuk Melihat Status Pendaftaran
                    </a>
                </div>
            </div>
        </section>
    @endif

    <x-spmb-strip />
@endsection
