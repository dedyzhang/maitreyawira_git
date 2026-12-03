@php
    $bagian = match (true) {
        request()->routeIs('berita.*') => 'Berita',
        request()->routeIs('lowongan.*') => 'Lowongan Kerja',
        request()->routeIs('profile.*') => 'Profil Sekolah',
        request()->routeIs('user.*') => 'Data Admin',
        request()->routeIs('sekolah.*') => 'Data Sekolah',
        request()->routeIs('spmb.interview.*') => 'Data Interview',
        request()->routeIs('spmb.hasil.*') => 'Hasil SPMB',
        request()->routeIs('spmb.settings', 'spmb.settings.*') => 'Setting SPMB',
        request()->routeIs('spmb.siswa', 'spmb.siswa.upload') => 'Pendaftaran Saya',
        request()->routeIs('spmb.*') => 'Data Siswa SPMB',
        default => 'Dashboard',
    };
    $peran = ['superadmin' => 'Superadmin', 'admin' => 'Admin Sekolah', 'siswa' => 'Calon Siswa'][$account->access] ?? ucfirst($account->access);
    $inisial = collect(preg_split('/\s+/', trim($account->name)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
@endphp
<header id="navbar" class="admin-topbar fixed top-0 right-0 left-0 z-30 lg:left-64">
    <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-grid size-10 place-items-center rounded-xl text-mw-navy hover:bg-mw-mist lg:hidden">
                <span class="sr-only">Buka menu</span>
                <span class="material-icons-round" aria-hidden="true">menu</span>
            </button>
            <img src="{{ Vite::asset('resources/images/logo.png') }}" class="size-8 lg:hidden" alt="" />
            <p class="truncate text-[15px] font-bold text-mw-navy sm:text-base">{{ $bagian }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('home.index') }}" target="_blank" rel="noopener" class="hidden items-center gap-1.5 rounded-full px-3 py-2 text-sm font-semibold text-mw-navy/70 hover:bg-mw-mist hover:text-mw-navy sm:inline-flex">
                <span class="material-icons-round !text-[18px]" aria-hidden="true">open_in_new</span> Lihat Website
            </a>
            <button type="button" data-dropdown-toggle="navbar-dropdown" data-dropdown-placement="bottom-end" class="flex items-center gap-2.5 rounded-full py-1 pl-1 pr-1 hover:bg-mw-mist sm:pr-3">
                <span class="grid size-9 place-items-center rounded-full bg-mw-gold text-sm font-extrabold text-mw-navy">{{ $inisial ?: '?' }}</span>
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block max-w-40 truncate text-sm font-bold text-mw-navy">{{ $account->name }}</span>
                    <span class="block text-xs text-mw-navy/55">{{ $peran }}</span>
                </span>
                <span class="material-icons-round hidden !text-[18px] text-mw-navy/50 sm:block" aria-hidden="true">expand_more</span>
            </button>
        </div>
    </div>
</header>
<div id="navbar-dropdown" class="z-50 hidden w-56 overflow-hidden rounded-2xl bg-white shadow-[0_20px_50px_-20px_rgb(10_37_88/0.45)] ring-1 ring-mw-navy/8">
    <div class="border-b border-mw-navy/8 px-4 py-3">
        <p class="truncate text-sm font-bold text-mw-navy">{{ $account->name }}</p>
        <p class="text-xs text-mw-navy/55">{{ $peran }}</p>
    </div>
    <div class="p-1.5">
        <a href="{{ route('home.index') }}" target="_blank" rel="noopener" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-mw-navy hover:bg-mw-mist sm:hidden">
            <span class="material-icons-round !text-[18px] text-mw-navy/60" aria-hidden="true">open_in_new</span> Lihat Website
        </a>
        <a href="{{ route('signout') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-mw-navy hover:bg-mw-mist">
            <span class="material-icons-round !text-[18px] text-mw-navy/60" aria-hidden="true">logout</span> Keluar
        </a>
    </div>
</div>
