@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/slider/home-slideshow1.jpg')" title="Berita" subtitle="Kumpulan Berita Sekolah Maitreyawira Tanjungpinang" />

    <section class="berita-place mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
        @if ($berita->isEmpty())
            <p class="rounded-2xl bg-mw-mist px-6 py-10 text-center text-mw-navy/70">Belum ada berita sekolah.</p>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($berita as $item)
                    <x-news-card :item="$item" :limit="100" />
                @endforeach
            </div>
            <div class="mt-12">
                {{ $berita->links() }}
            </div>
        @endif
    </section>
@endsection
