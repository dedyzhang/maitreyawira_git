@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/spmb.png')" img-class="background-horizontalscroll" title="SPMB" subtitle="Sistem Penerimaan Siswa Baru" />

    {{-- Pengantar --}}
    <section class="relative overflow-hidden">
        <div class="mx-auto max-w-5xl px-6 pt-14 sm:pt-20 text-center lg:px-8 lg:pt-28">
            <p class="text-sm font-semibold text-mw-blue sm:text-lg md:text-xl">Sistem Penerimaan Siswa Baru</p>
            <h2 class="mx-auto mt-5 max-w-4xl mw-display sm:mt-6">
                Sistem Penerimaan Siswa Baru Sekolah Maitreyawira didasarkan pada visi dan misi sekolah untuk menciptakan lingkungan belajar yang harmonis bagi semua siswa.
            </h2>
            <p class="mt-6 inline-flex rounded-full bg-mw-gold px-5 py-2.5 text-sm font-bold text-mw-navy sm:mt-8 sm:px-6 sm:py-3 sm:text-base md:text-lg">
                Ayo Daftar & Bergabung Bersama Kami</p>
        </div>
        <div class="mx-auto mt-12 flex max-w-5xl items-end justify-between gap-2 px-4 sm:px-6 lg:mt-16">
            <img src="{{ Vite::asset('resources/images/spmb/cowok_smp.png') }}" class="reveal w-[22%] max-w-[200px]" alt="" />
            <img src="{{ Vite::asset('resources/images/spmb/cewek_tk.png') }}" class="reveal-500 w-[22%] max-w-[200px]" alt="" />
            <img src="{{ Vite::asset('resources/images/spmb/cowok_tk_binsen.png') }}" class="reveal-750 w-[22%] max-w-[200px]" alt="" />
            <img src="{{ Vite::asset('resources/images/spmb/cewek_smp_binsen.png') }}" class="reveal-250 w-[22%] max-w-[200px]" alt="" />
        </div>
    </section>

    {{-- Foto sekolah --}}
    <section class="bg-mw-sky py-14 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-3xl px-6 text-center lg:px-8">
            <h2 class="mw-h3">Foto Sekolah Kita</h2>
            <p class="mw-body mt-4">Mari bergabung bersama kami dan dapatkan pengalaman belajar yang luar biasa bersama guru-guru kami yang berdedikasi, profesional, dan penuh inspirasi.</p>
        </div>
        <div class="mt-12 w-full overflow-hidden">
            <div class="photobanner slider photo-strip">
                @foreach ([
                    'resources/images/school/fasilitas3.jpeg',
                    'resources/images/school/keunggulan7.jpg',
                    'resources/images/school/keunggulan8.jpg',
                    'resources/images/school/keunggulan11.jpg',
                    'resources/images/school/keunggulan9.jpg',
                    'resources/images/school/pencapaian6.jpg',
                    'resources/images/school/keunggulan2.jpeg',
                    'resources/images/school/keunggulan1.jpg',
                    'resources/images/school/fasilitas1.jpg',
                ] as $foto)
                    <div>
                        <img src="{{ Vite::asset($foto) }}" class="aspect-[4/3] w-full rounded-2xl object-cover" alt="">
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Info SPMB per sekolah --}}
    <section>
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <h2 class="mw-h2">Info SPMB Masing-Masing Sekolah</h2>
                <p class="mw-body mt-4">Silahkan Klik Salah Satu dari Sekolah Ini untuk mengetahui Info Pendaftaran</p>
            </div>
            <x-school-grid route="home.spmb.sekolah" class="mt-12" />
        </div>
    </section>

    <x-spmb-strip />

    <script type="module">
        $('.slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            arrows: false,
            dots: false,
            pauseOnHover: false,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                    }
                }
            ]
        });
    </script>
@endsection
