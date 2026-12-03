@extends('layouts.mainhome')

@section('container')
    {{-- Tanpa banner: header langsung putih (tidak ada .header-besar) --}}
    <div id="first-div" class="pt-28 lg:pt-36">
        <article class="berita-place pb-14 sm:pb-20 lg:pb-28">
            <div class="mx-auto max-w-3xl px-6 text-center lg:px-8">
                <a href="{{ route('home.berita') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-mw-blue hover:text-mw-navy">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.5 15L7.5 10l5-5"/></svg>
                    Berita
                </a>
                <h1 class="mt-5 mw-article-title">{{$berita->judul}}</h1>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-mw-navy/65 sm:text-[15px]">
                    <span class="inline-flex items-center gap-2"><span class="material-icons-round !text-[20px] text-mw-blue" aria-hidden="true">access_time</span>Dibuat Tanggal {{ date('d F Y', strtotime($berita->tanggal)) }}</span>
                    <span class="inline-flex items-center gap-2"><span class="material-icons-round !text-[20px] text-mw-blue" aria-hidden="true">account_circle</span>Posting By Admin {{$berita->sekolah->kode}}</span>
                </div>
            </div>
            <div class="image-place mx-auto mt-10 max-w-5xl px-6 lg:mt-14 lg:px-8">
                <img src="{{ asset('storage/berita/'.$berita->gambar) }}" class="mx-auto max-h-[640px] w-auto max-w-full rounded-3xl object-contain" alt="" onerror="this.onerror=null;this.src='{{ Vite::asset('resources/images/no_image.jpg') }}'">
            </div>
            <div class="text-place mw-prose mx-auto mt-10 max-w-3xl px-6 lg:mt-14 lg:px-8 lg:text-lg">
                {!! $berita->isi !!}
            </div>
        </article>
    </div>
@endsection
