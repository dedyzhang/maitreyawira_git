<footer class="bg-mw-navy text-white">
    <div class="mx-auto max-w-7xl px-6 pt-12 pb-8 sm:pt-16 lg:px-8">
        <div class="flex flex-col gap-5 border-b border-white/10 pb-10 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <img class="size-12 sm:size-14" src="{{ Vite::asset('resources/images/logo.png') }}" alt="" />
                <p class="max-w-[16rem] text-base/snug font-extrabold tracking-tight sm:text-lg/snug">Sekolah Maitreyawira Tanjungpinang</p>
            </div>
            <p class="text-sm font-semibold text-mw-gold sm:text-base">Bright Heart, Bright Mind, Bright Future</p>
        </div>
        <div class="grid grid-cols-1 gap-8 py-10 sm:gap-10 sm:py-12 md:grid-cols-12">
            <div class="md:col-span-5">
                <h3 class="text-base font-bold">About Maitreyawira <br class="hidden md:block">Tanjungpinang</h3>
                <p class="mt-3 max-w-md text-sm/6 text-white/70 sm:mt-4 sm:text-[15px]/7">
                    Sekolah Maitreyawira Tanjungpinang adalah lembaga pendidikan yang berlandaskan nilai-nilai humanis dan cinta kasih universal. Mengusung pendekatan holistik dalam pembelajaran, sekolah ini berkomitmen membentuk peserta didik yang tidak hanya unggul secara akademik, tetapi juga memiliki karakter mulia, empati, dan tanggung jawab sosial.
                </p>
            </div>
            <div class="md:col-span-4">
                <h3 class="text-base font-bold">Kontak Kami</h3>
                <p class="mt-3 flex gap-3 text-sm/6 text-white/70 sm:mt-4 sm:text-[15px]/7">
                    <i class="fa-solid fa-location-dot mt-1.5 text-mw-gold" aria-hidden="true"></i>
                    <span>Gedung Sekolah Maitreyawira Tanjungpinang, Jl. Ir Sutami No 38, Bukit Bestari, Tanjungpinang, Kepulauan Riau, Indonesia</span>
                </p>
            </div>
            <div class="md:col-span-3">
                <h3 class="text-base font-bold">Quick Links</h3>
                <ul class="mt-3 space-y-2 text-sm sm:mt-4 sm:text-[15px]">
                    <li><a href="{{ route('home.index') }}" class="text-white/70 transition hover:text-mw-gold">Beranda</a></li>
                    <li><a href="{{ route('home.visimisi') }}" class="text-white/70 transition hover:text-mw-gold">Visi Misi Sekolah</a></li>
                    <li><a href="{{ route('home.keunggulan') }}" class="text-white/70 transition hover:text-mw-gold">Keunggulan Sekolah</a></li>
                    <li><a href="{{ route('home.spmb.index') }}" class="text-white/70 transition hover:text-mw-gold">Sistem Penerimaan Siswa Baru</a></li>
                    <li><a href="{{ route('home.lowongan') }}" class="text-white/70 transition hover:text-mw-gold">Lowongan Kerja</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 pt-6">
            <p class="text-center text-sm text-white/50 md:text-left">Copyright 2025 &copy; Sekolah Maitreyawira Tanjungpinang | All Rights Reserved</p>
        </div>
    </div>
</footer>
