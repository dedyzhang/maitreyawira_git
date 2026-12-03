@extends('layouts.mainhome')

@section('container')
    {{-- Hero slider --}}
    <div id="first-div" class="hero header-besar">
        <div class="hero-slider">
            <div class="hero-slide">
                <img class="hero-img" src="{{ Vite::asset('resources/images/slider/home-slideshow1.jpg') }}" alt=""/>
                <div class="hero-scrim"></div>
                <div class="hero-content">
                    <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                        <div class="hero-text max-w-4xl">
                            <h1 class="hero-title">
                                <span class="hero-title-lead">SEKOLAH</span>
                                MAITREYAWIRA TANJUNGPINANG
                            </h1>
                            <p class="hero-lead">Menginspirasi, Mendidik, dan Membangun Generasi Unggul</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-slide">
                <img class="hero-img" src="{{ Vite::asset('resources/images/slider/home-slideshow2.jpg') }}" alt=""/>
                <div class="hero-scrim"></div>
                <div class="hero-content">
                    <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                        <div class="hero-text max-w-3xl">
                            <h2 class="hero-title">LEARN WITH US</h2>
                            <p class="hero-lead">Temukan potensi terbaikmu. Belajar,tumbuh,dan raih impian bersama kami</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-slide">
                <img class="hero-img" src="{{ Vite::asset('resources/images/slider/home-slideshow3.jpeg') }}" alt=""/>
                <div class="hero-scrim"></div>
                <div class="hero-content">
                    <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                        <div class="hero-text max-w-3xl">
                            <h2 class="hero-title">Menumbuhkan Karakter, Menggapai Prestasi</h2>
                            <p class="hero-lead">Mengutamakan pembentukan karakter sebagai fondasi untuk meraih keberhasilan akademik maupun non-akademik.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-slide">
                <img class="hero-img" src="{{ Vite::asset('resources/images/slider/home-slideshow4.jpg') }}" alt=""/>
                <div class="hero-scrim"></div>
                <div class="hero-content">
                    <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                        <div class="hero-text max-w-3xl">
                            <h2 class="hero-title">Belajar dengan Hati, Berkarya untuk Negeri</h2>
                            <p class="hero-lead">Menghadirkan pendidikan yang tulus dan inspiratif demi melahirkan generasi yang siap berkontribusi bagi bangsa.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-slide">
                <img class="hero-img" src="{{ Vite::asset('resources/images/slider/home-slideshow5.jpg') }}" alt=""/>
                <div class="hero-scrim"></div>
                <div class="hero-content">
                    <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                        <div class="hero-text max-w-3xl">
                            <h2 class="hero-title">Mengasah Potensi, Menggapai Mimpi</h2>
                            <p class="hero-lead">Memberikan ruang dan dukungan bagi setiap siswa untuk berkembang sesuai minat dan bakatnya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-controls">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 lg:px-8">
                <div class="hero-dots"></div>
                <div class="hero-arrows flex gap-3"></div>
            </div>
        </div>
    </div>

    {{-- Akses cepat --}}
    <div class="relative z-10 -mt-12 px-4 sm:px-6 lg:-mt-20">
        <div class="mx-auto max-w-5xl rounded-3xl bg-white shadow-[0_30px_70px_-30px_rgb(10_37_88/0.5)] ring-1 ring-mw-navy/5">
            <div class="grid grid-cols-3 divide-x divide-mw-navy/8">
                <a href="{{ route('home.spmb.index') }}" class="header-icon group flex flex-col items-center gap-2 rounded-l-3xl px-2 py-4 text-center transition hover:bg-mw-mist sm:flex-row sm:gap-4 sm:px-6 sm:py-5 sm:text-left lg:px-8 lg:py-7">
                    <img class="size-12 shrink-0 sm:size-16 lg:size-[4.5rem]" src="{{ Vite::asset('resources/images/Icon/header-icon1.png') }}" alt="" />
                    <span>
                        <span class="block text-[15px] font-extrabold tracking-tight text-mw-navy sm:text-xl lg:text-2xl">Daftar</span>
                        <span class="block text-xs font-semibold text-mw-navy/65 sm:text-base lg:text-lg">Sekolah Kami</span>
                    </span>
                </a>
                <a href="{{ route('home.lowongan') }}" class="header-icon group flex flex-col items-center gap-2 px-2 py-4 text-center transition hover:bg-mw-mist sm:flex-row sm:gap-4 sm:px-6 sm:py-5 sm:text-left lg:px-8 lg:py-7">
                    <img class="size-12 shrink-0 sm:size-16 lg:size-[4.5rem]" src="{{ Vite::asset('resources/images/Icon/header-icon2.png') }}" alt="" />
                    <span>
                        <span class="block text-[15px] font-extrabold tracking-tight text-mw-navy sm:text-xl lg:text-2xl">Ngajar</span>
                        <span class="block text-xs font-semibold text-mw-navy/65 sm:text-base lg:text-lg">Bersama Kami</span>
                    </span>
                </a>
                <a href="{{ route('home.tour') }}" class="header-icon group flex flex-col items-center gap-2 rounded-r-3xl px-2 py-4 text-center transition hover:bg-mw-mist sm:flex-row sm:gap-4 sm:px-6 sm:py-5 sm:text-left lg:px-8 lg:py-7">
                    <img class="size-12 shrink-0 sm:size-16 lg:size-[4.5rem]" src="{{ Vite::asset('resources/images/Icon/header-icon3.png') }}" alt="" />
                    <span>
                        <span class="block text-[15px] font-extrabold tracking-tight text-mw-navy sm:text-xl lg:text-2xl">Keliling</span>
                        <span class="block text-xs font-semibold text-mw-navy/65 sm:text-base lg:text-lg">Sekolah Kami</span>
                    </span>
                </a>
            </div>
        </div>
    </div>

    {{-- Alasan Sekolah Disini --}}
    <section class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-28">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <img class="mb-4 w-12 sm:mb-6 sm:w-16 lg:w-20" src="{{ Vite::asset('resources/images/Icon/icon-airplane.svg') }}" alt="" />
                <h2 class="title-sentence mw-h2">KENAPA SEKOLAH DI SINI ??</h2>
            </div>
            <div class="lg:col-span-7 lg:pt-24">
                <p class="text-[15px]/7 text-mw-navy/75 sm:text-lg/8 lg:text-xl/9"><b class="font-bold text-mw-navy">Sekolah Maitreyawira Tanjungpinang</b> adalah pilihan tepat bagi orang tua yang ingin pendidikan terbaik untuk anaknya. Dengan lingkungan belajar yang aman, nyaman, dan penuh kasih, kami mengembangkan karakter, kecerdasan, dan keterampilan siswa secara seimbang. Didukung oleh tenaga pendidik profesional serta pendekatan pembelajaran yang aktif dan berwawasan global, Sekolah Maitreyawira membentuk generasi yang cerdas, berakhlak mulia, dan siap menghadapi masa depan.</p>
            </div>
        </div>
    </section>

    {{-- Sekolah Kami --}}
    <section class="home-schools">
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <h2 class="title-sentence mw-h2">SEKOLAH KAMI</h2>
                <p class="mt-4 text-[15px]/7 text-mw-navy/75 sm:mt-5 sm:text-base/7 lg:text-lg/8">Berikut adalah sekolah-sekolah yang berada di bawah naungan Sekolah Maitreyawira, yang bersama-sama mengusung visi dan misi pendidikan humanis serta berbasis nilai-nilai cinta kasih universal untuk membentuk generasi yang cerdas, berkarakter, dan peduli sesama.</p>
            </div>
            <x-school-grid route="home.profile" class="mt-12" />
        </div>
    </section>

    {{-- Motto Sekolah --}}
    <x-motto-band />

    {{-- Berita Kami --}}
    <x-news-section :berita="$berita" />

    <script type="module">
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        $(".hero-slider").slick({
            fade: true,
            infinite: true,
            speed: reduceMotion ? 0 : 900,
            cssEase: 'ease',
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            pauseOnHover: false,
            arrows: true,
            dots: true,
            appendDots: $(".hero-dots"),
            appendArrows: $(".hero-arrows"),
            ...window.carouselArrows("hero-arrow", "Slide sebelumnya", "Slide berikutnya"),
        });
    </script>
@endsection