@php
    $chevron = '<svg class="size-4 flex-none opacity-70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>';
@endphp
<header id="site-header" class="site-header fixed inset-x-0 top-0 z-50">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-3 sm:px-6 lg:px-8" aria-label="Global">
        <a href="/" class="flex min-w-0 shrink-0 items-center gap-3 lg:flex-1">
            <span class="sr-only">Sekolah Maitreyawira TPI</span>
            <img class="h-10 w-auto shrink-0 sm:h-12" src="{{ Vite::asset('resources/images/logo.png') }}" alt="">
            <span class="ganti-warna whitespace-nowrap leading-tight" aria-hidden="true">
                <span class="block text-[15px] font-extrabold tracking-tight sm:text-[17px]">Sekolah Maitreyawira</span>
                <span class="block text-xs font-medium opacity-80 sm:text-sm">Tanjungpinang</span>
            </span>
        </a>
        <div class="flex lg:hidden">
            <button type="button" class="ganti-warna -m-2 inline-flex items-center justify-center rounded-full p-2.5 cursor-pointer open-main-menu" aria-controls="mobile-menu" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
        <div class="hidden items-center xl:gap-x-1 lg:flex">
            <button type="button" class="nav-link ganti-warna has-submenu" data-target="#menu-sekolah" aria-controls="menu-sekolah" aria-expanded="false">
                Sekolah {!! $chevron !!}
            </button>
            <button type="button" class="nav-link ganti-warna has-submenu" data-target="#menu-tentang" aria-controls="menu-tentang" aria-expanded="false">
                Tentang Sekolah {!! $chevron !!}
            </button>
            <button type="button" class="nav-link ganti-warna has-submenu" data-target="#menu-bergabung" aria-controls="menu-bergabung" aria-expanded="false">
                Bergabung {!! $chevron !!}
            </button>
            <a href="{{ route('home.galeri') }}" class="nav-link ganti-warna">Galeri</a>
            <a href="{{ route('home.berita') }}" class="nav-link ganti-warna">Berita</a>
            <a href="{{ route('home.kontak') }}" class="nav-link ganti-warna">Contact Us</a>
            <a href="/user/signin" class="nav-login ganti-warna">Login</a>
        </div>
    </nav>

    <!-- Mobile menu -->
    <div class="lg:hidden hidden" role="dialog" aria-modal="true" aria-label="Menu" id="mobile-menu">
        <div class="tutup-menu fixed inset-0 z-50 bg-mw-navy/40"></div>
        <div class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white px-5 py-3 sm:max-w-sm sm:px-6 sm:shadow-2xl">
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <span class="sr-only">Sekolah Maitreyawira TPI</span>
                    <img class="h-10 w-auto sm:h-12" src="{{ Vite::asset('resources/images/logo.png') }}" alt="">
                    <span class="leading-tight text-mw-navy" aria-hidden="true">
                        <span class="block text-[15px] font-extrabold tracking-tight sm:text-[17px]">Sekolah Maitreyawira</span>
                        <span class="block text-xs font-medium text-mw-navy/70 sm:text-sm">Tanjungpinang</span>
                    </span>
                </a>
                <button type="button" class="-m-2 rounded-full p-2.5 text-mw-navy hover:bg-mw-mist tutup-menu cursor-pointer">
                    <span class="sr-only">Close menu</span>
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mt-6 flow-root">
                <div class="-my-2 space-y-1 py-2">
                    <div>
                        <button type="button" class="mobile-submenu flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2.5 text-base/7 font-semibold text-mw-navy hover:bg-mw-mist" aria-expanded="false" data-target="#disclosure-1">
                            Sekolah
                            <svg class="size-5 flex-none transition-all duration-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </button>
                        <div class="invisible max-h-0 space-y-0.5 overflow-hidden opacity-0 transition-all duration-300 ease-out" id="disclosure-1">
                            <p class="mx-3 mt-2 border-b-2 border-mw-gold pb-1.5 pt-1 text-sm font-bold text-mw-navy">Sekolah Maitreyawira</p>
                            <a href="{{ route('home.profile','kbtk') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">KB/TK Maitreyawira</a>
                            <a href="{{ route('home.profile','sd') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">SD Maitreyawira</a>
                            <a href="{{ route('home.profile','smp') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">SMP Maitreyawira</a>
                            <a href="{{ route('home.profile','sma') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">SMA Maitreyawira</a>
                            <a href="{{ route('home.profile','smk') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">SMK Maitreyawira</a>
                            <p class="mx-3 mt-3 border-b-2 border-mw-gold pb-1.5 pt-1 text-sm font-bold text-mw-navy">Sekolah Maitreyawira Bintan Center</p>
                            <a href="{{ route('home.profile','kbtkbc') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">KB/TK Maitreyawira Bintan Center</a>
                            <a href="{{ route('home.profile','sdbc') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">SD Maitreyawira Bintan Center</a>
                            <a href="{{ route('home.profile','smpbc') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">SMP Maitreyawira Bintan Center</a>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="mobile-submenu flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2.5 text-base/7 font-semibold text-mw-navy hover:bg-mw-mist" aria-expanded="false" data-target="#disclosure-2">
                            Tentang Sekolah
                            <svg class="size-5 flex-none transition-all duration-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </button>
                        <div class="invisible max-h-0 space-y-0.5 overflow-hidden opacity-0 transition-all duration-300 ease-out" id="disclosure-2">
                            <a href="{{ route('home.visimisi') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">Visi Misi Sekolah</a>
                            <a href="{{ route('home.fasilitas') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">Fasilitas</a>
                            <a href="{{ route('home.keunggulan') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">Keungulan Sekolah</a>
                            <a href="{{ route('home.pencapaian') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">Pencapaian Sekolah</a>
                            <a href="{{ route('home.tour') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">School Tour</a>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="mobile-submenu flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2.5 text-base/7 font-semibold text-mw-navy hover:bg-mw-mist" aria-expanded="false" data-target="#disclosure-3">
                            Bergabung
                            <svg class="size-5 flex-none transition-all duration-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                        </button>
                        <div class="invisible max-h-0 space-y-0.5 overflow-hidden opacity-0 transition-all duration-300 ease-out" id="disclosure-3">
                            <a href="{{ route('home.spmb.index') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">Sistem Penerimaan Sistem Baru</a>
                            <a href="{{ route('home.lowongan') }}" class="block rounded-lg py-2 pl-6 pr-3 text-sm/7 font-semibold text-mw-navy/85 hover:bg-mw-mist">Lowongan Kerja</a>
                        </div>
                    </div>
                    <a href="{{ route('home.galeri') }}" class="block rounded-xl px-3 py-2.5 text-base/7 font-semibold text-mw-navy hover:bg-mw-mist">Galeri</a>
                    <a href="{{ route('home.berita') }}" class="block rounded-xl px-3 py-2.5 text-base/7 font-semibold text-mw-navy hover:bg-mw-mist">Berita</a>
                    <a href="{{ route('home.kontak') }}" class="block rounded-xl px-3 py-2.5 text-base/7 font-semibold text-mw-navy hover:bg-mw-mist">Contact Us</a>
                </div>
                <div class="mt-6 border-t border-mw-navy/10 pt-6">
                    <a href="/user/signin" class="block rounded-full border-[1.5px] border-mw-navy px-4 py-2.5 text-center text-base font-bold text-mw-navy hover:bg-mw-navy hover:text-white">Login</a>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Menu Dropdown (desktop) --}}

{{-- Menu Sekolah --}}
<div class="sub-menu mega-panel hidden" id="menu-sekolah">
    <div class="w-full max-w-6xl rounded-3xl bg-white p-4 shadow-[0_30px_60px_-24px_rgb(10_37_88/0.45)] ring-1 ring-mw-navy/5">
        <div class="grid grid-cols-12 gap-4">
            <div class="hidden xl:col-span-3 xl:block">
                <a href="{{ route('home.sekolah') }}" class="group block h-full overflow-hidden rounded-2xl bg-mw-mist">
                    <img class="h-44 w-full object-cover transition duration-300 group-hover:scale-[1.03]" src="{{ Vite::asset('resources/images/school/fasilitas3.jpg') }}" alt="">
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-mw-navy">Tentang Sekolah Kami</h3>
                        <span class="btn-gold mt-4 w-full">Pelajari Selengkapnya</span>
                    </div>
                </a>
            </div>
            <div class="col-span-8 px-2 py-3 xl:col-span-6">
                <h4 class="px-3 text-sm font-bold text-mw-navy/60">Maitreyawira</h4>
                <div class="mt-2 grid grid-cols-2 gap-1">
                    <a href="{{ route('home.profile','kbtk') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">KB/TK Maitreyawira</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Taman Kanak & Kelompok Belajar Umur 4 - 6</span>
                        </span>
                    </a>
                    <a href="{{ route('home.profile','sd') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">SD Maitreyawira</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Tingkat Dasar Umur 6 - 12</span>
                        </span>
                    </a>
                    <a href="{{ route('home.profile','smp') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">SMP Maitreyawira</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Tingkat Menengah Umur 13 - 15</span>
                        </span>
                    </a>
                    <a href="{{ route('home.profile','sma') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">SMA Maitreyawira</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Tingkat Menengah Keatas Umur 15 - 17</span>
                        </span>
                    </a>
                    <a href="{{ route('home.profile','smk') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">SMK Maitreyawira</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Tingkat Menengah Kejuruan Umur 15 - 17</span>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-span-4 border-l border-mw-navy/8 px-2 py-3 xl:col-span-3">
                <h4 class="px-3 text-sm font-bold text-mw-navy/60">Maitreyawira Bintan Center</h4>
                <div class="mt-2 grid gap-1">
                    <a href="{{ route('home.profile','kbtkbc') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">KB/TK Maitreyawira Bintan Center</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Taman Kanak & Kelompok Belajar Umur 4 - 6</span>
                        </span>
                    </a>
                    <a href="{{ route('home.profile','sdbc') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">SD Maitreyawira Bintan Center</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Tingkat Dasar Umur 6 - 12</span>
                        </span>
                    </a>
                    <a href="{{ route('home.profile','smpbc') }}" class="mega-link">
                        <span class="flex size-11 flex-none items-center justify-center rounded-xl bg-mw-mist"><img class="size-9" src="{{ Vite::asset('resources/images/logo.png') }}" alt=""></span>
                        <span>
                            <span class="block font-semibold text-mw-navy">SMP Maitreyawira Bintan Center</span>
                            <span class="mt-0.5 block text-xs/5 text-mw-navy/60">Tingkat Menengah Umur 13 - 15</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Menu Tentang Sekolah --}}
<div class="sub-menu mega-panel hidden" id="menu-tentang">
    <div class="w-full max-w-4xl rounded-3xl bg-white p-4 shadow-[0_30px_60px_-24px_rgb(10_37_88/0.45)] ring-1 ring-mw-navy/5">
        <div class="grid grid-cols-3 gap-4">
            <a href="{{ route('home.visimisi') }}" class="group block overflow-hidden rounded-2xl bg-mw-mist">
                <img class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03]" src="{{ Vite::asset('resources/images/header/visimisi.jpg') }}" alt="">
                <div class="p-5">
                    <h3 class="text-lg font-bold text-mw-navy">Visi Misi Sekolah</h3>
                    <span class="btn-gold mt-4 w-full">Pelajari Selengkapnya</span>
                </div>
            </a>
            <a href="{{ route('home.fasilitas') }}" class="group block overflow-hidden rounded-2xl bg-mw-mist">
                <img class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03]" src="{{ Vite::asset('resources/images/header/fasilitas.jpg') }}" alt="">
                <div class="p-5">
                    <h3 class="text-lg font-bold text-mw-navy">Fasilitas</h3>
                    <span class="btn-gold mt-4 w-full">Pelajari Selengkapnya</span>
                </div>
            </a>
            <div class="flex flex-col justify-center gap-1 px-1">
                <a href="{{ route('home.keunggulan') }}" class="mega-link font-semibold text-mw-navy">Keunggulan Sekolah</a>
                <a href="{{ route('home.pencapaian') }}" class="mega-link font-semibold text-mw-navy">Pencapaian Sekolah</a>
                <a href="{{ route('home.tour') }}" class="mega-link font-semibold text-mw-navy">School Tour</a>
            </div>
        </div>
    </div>
</div>
{{-- Menu Bergabung --}}
<div class="sub-menu mega-panel hidden" id="menu-bergabung">
    <div class="w-full max-w-2xl rounded-3xl bg-white p-4 shadow-[0_30px_60px_-24px_rgb(10_37_88/0.45)] ring-1 ring-mw-navy/5">
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('home.spmb.index') }}" class="group block overflow-hidden rounded-2xl bg-mw-mist">
                <img class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03]" src="{{ Vite::asset('resources/images/header/pencapaian.jpeg') }}" alt="">
                <div class="p-5">
                    <h3 class="text-lg font-bold text-mw-navy">Sistem Penerimaan Siswa Baru</h3>
                    <span class="btn-gold mt-4 w-full">Pelajari Selengkapnya</span>
                </div>
            </a>
            <a href="{{ route('home.lowongan') }}" class="group block overflow-hidden rounded-2xl bg-mw-mist">
                <img class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03]" src="{{ Vite::asset('resources/images/school/keunggulan11.jpg') }}" alt="">
                <div class="p-5">
                    <h3 class="text-lg font-bold text-mw-navy">Lowongan Kerja</h3>
                    <span class="btn-gold mt-4 w-full">Pelajari Selengkapnya</span>
                </div>
            </a>
        </div>
    </div>
</div>
