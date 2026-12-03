@php
    // Menu aktif ditandai dari nama route yang sedang dibuka
    $aktif = fn (...$pola) => request()->routeIs(...$pola);
    $menu = function (string $route, string $ikon, string $label, array $pola) use ($aktif) {
        return ['href' => route($route), 'ikon' => $ikon, 'label' => $label, 'aktif' => $aktif(...$pola)];
    };
@endphp
<aside id="logo-sidebar" class="admin-sidebar fixed top-0 left-0 z-40 flex h-screen w-64 -translate-x-full flex-col transition-transform lg:translate-x-0" aria-label="Sidebar">
    {{-- Identitas --}}
    <a href="{{ route('home') }}" class="flex items-center gap-3 px-5 pt-5 pb-6">
        <img src="{{ Vite::asset('resources/images/logo.png') }}" class="size-11 shrink-0" alt="" />
        <span class="leading-tight">
            <span class="block text-[15px] font-extrabold tracking-tight text-white">Maitreyawira</span>
            <span class="block text-xs font-medium text-white/55">Panel Admin Sekolah</span>
        </span>
    </a>

    <nav class="flex-1 overflow-y-auto px-3 pb-4">
        <ul class="space-y-1">
            <li>
                @php($m = $menu('home', 'space_dashboard', 'Dashboard', ['home']))
                <a href="{{ $m['href'] }}" @class(['admin-nav-link', 'is-active' => $m['aktif']]) @if($m['aktif']) aria-current="page" @endif>
                    <span class="material-icons-round" aria-hidden="true">{{ $m['ikon'] }}</span>{{ $m['label'] }}
                </a>
            </li>
        </ul>

        @canany(['admin','superadmin'])
            <p class="admin-nav-group">Konten Website</p>
            <ul class="space-y-1">
                @foreach ([
                    $menu('berita.index', 'newspaper', 'Berita', ['berita.*']),
                    $menu('lowongan.index', 'work_outline', 'Lowongan Kerja', ['lowongan.*']),
                    $menu('profile.index', 'apartment', 'Profil Sekolah', ['profile.*']),
                ] as $m)
                    <li>
                        <a href="{{ $m['href'] }}" @class(['admin-nav-link', 'is-active' => $m['aktif']]) @if($m['aktif']) aria-current="page" @endif>
                            <span class="material-icons-round" aria-hidden="true">{{ $m['ikon'] }}</span>{{ $m['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="admin-nav-group">Penerimaan Siswa (SPMB)</p>
            <ul class="space-y-1">
                @foreach ([
                    $menu('spmb.index', 'groups', 'Data Siswa', ['spmb.index', 'spmb.show', 'spmb.daftar', 'spmb.edit', 'spmb.informasi', 'spmb.siswa.detail', 'spmb.siswa.get.upload']),
                    $menu('spmb.interview.index', 'record_voice_over', 'Data Interview', ['spmb.interview.*']),
                    $menu('spmb.hasil.index', 'fact_check', 'Hasil SPMB', ['spmb.hasil.*']),
                    $menu('spmb.settings.index', 'tune', 'Setting SPMB', ['spmb.settings', 'spmb.settings.*']),
                ] as $m)
                    <li>
                        <a href="{{ $m['href'] }}" @class(['admin-nav-link', 'is-active' => $m['aktif']]) @if($m['aktif']) aria-current="page" @endif>
                            <span class="material-icons-round" aria-hidden="true">{{ $m['ikon'] }}</span>{{ $m['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endcanany

        @can('superadmin')
            <p class="admin-nav-group">Pengaturan</p>
            <ul class="space-y-1">
                @foreach ([
                    $menu('user.index', 'manage_accounts', 'Data Admin', ['user.*']),
                    $menu('sekolah.index', 'domain', 'Data Sekolah', ['sekolah.*']),
                ] as $m)
                    <li>
                        <a href="{{ $m['href'] }}" @class(['admin-nav-link', 'is-active' => $m['aktif']]) @if($m['aktif']) aria-current="page" @endif>
                            <span class="material-icons-round" aria-hidden="true">{{ $m['ikon'] }}</span>{{ $m['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endcan

        @can('siswa')
            <p class="admin-nav-group">Pendaftaran Saya</p>
            <ul class="space-y-1">
                @foreach ([
                    $menu('spmb.siswa', 'badge', 'Identitas Pribadi', ['spmb.siswa']),
                    $menu('spmb.siswa.upload', 'upload_file', 'Upload', ['spmb.siswa.upload']),
                ] as $m)
                    <li>
                        <a href="{{ $m['href'] }}" @class(['admin-nav-link', 'is-active' => $m['aktif']]) @if($m['aktif']) aria-current="page" @endif>
                            <span class="material-icons-round" aria-hidden="true">{{ $m['ikon'] }}</span>{{ $m['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endcan
    </nav>

    <div class="border-t border-white/10 px-3 py-3">
        <a href="{{ route('signout') }}" class="admin-nav-link">
            <span class="material-icons-round" aria-hidden="true">logout</span>Keluar
        </a>
    </div>
</aside>
