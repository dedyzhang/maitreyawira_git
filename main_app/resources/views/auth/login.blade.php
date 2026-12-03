<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0a2558">

        <title>Login - Maitreyawira TPI</title>
         <!-- Fonts -->
         <link rel="preconnect" href="https://fonts.bunny.net">
         <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
         <link rel="shortcut icon" href="{{ Vite::asset('resources/images/logo.png') }}" type="image/x-icon">

         <!-- Styles / Scripts -->
         @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
             @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="admin-shell font-jakarta antialiased">
        <div class="grid min-h-svh lg:grid-cols-2">
            {{-- Foto sekolah (desktop) --}}
            <aside class="relative hidden overflow-hidden bg-mw-navy lg:block">
                @php
                    $gedungLogin = [
                        ['foto' => 'resources/images/smp.jpg', 'nama' => 'Gedung KB · TK · SD · SMP', 'posisi' => 'object-center'],
                        ['foto' => 'resources/images/school/fasilitas3.1.jpg', 'nama' => 'Gedung Bintan Center', 'posisi' => 'object-[50%_40%]'],
                        ['foto' => 'resources/images/school/fasilitas3.jpg', 'nama' => 'Gedung SMA · SMK', 'posisi' => 'object-center'],
                    ];
                @endphp
                {{-- Slideshow 3 gedung sekolah --}}
                <div id="login-gedung" class="absolute inset-0">
                    @foreach ($gedungLogin as $g)
                        <img src="{{ Vite::asset($g['foto']) }}" alt="{{ $g['nama'] }}" data-slide="{{ $loop->index }}"
                            @class(['login-slide absolute inset-0 size-full object-cover', $g['posisi'], 'is-active' => $loop->first])
                            @if (!$loop->first) loading="lazy" @endif>
                    @endforeach
                </div>
                <div class="absolute inset-0 bg-[linear-gradient(0deg,rgb(8_27_68/0.92)_0%,rgb(8_27_68/0.55)_45%,rgb(8_27_68/0.25)_100%)]"></div>
                <div class="relative flex h-full flex-col justify-between p-10 xl:p-14">
                    <a href="{{ route('home.index') }}" class="flex items-center gap-3 text-white">
                        <img src="{{ Vite::asset('resources/images/logo.png') }}" class="size-12" alt="">
                        <span class="leading-tight">
                            <span class="block text-lg font-extrabold tracking-tight">Sekolah Maitreyawira</span>
                            <span class="block text-sm text-white/75">Tanjungpinang</span>
                        </span>
                    </a>
                    <div>
                        <x-logo-stars class="mb-6 w-44" />
                        <p class="text-[clamp(1.75rem,2.6vw,2.5rem)] font-extrabold leading-tight tracking-tight text-white">Bright Heart, Bright Mind, Bright Future</p>
                        <div class="mt-8 flex flex-wrap items-center gap-2" role="tablist" aria-label="Pilih gedung sekolah">
                            @foreach ($gedungLogin as $g)
                                <button type="button" role="tab" data-goto="{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    class="login-dot group inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/80 backdrop-blur transition hover:bg-white/20 hover:text-white aria-selected:border-mw-gold aria-selected:bg-mw-gold aria-selected:text-mw-navy">
                                    <span class="relative h-1 w-6 overflow-hidden rounded-full bg-white/30 group-aria-selected:bg-mw-navy/20">
                                        <span class="login-dot-bar absolute inset-y-0 left-0 w-0 rounded-full bg-mw-navy"></span>
                                    </span>
                                    {{ $g['nama'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Form --}}
            <main class="flex flex-col justify-center px-5 py-10 sm:px-10">
                <div class="mx-auto w-full max-w-sm">
                    <a href="{{ route('home.index') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                        <img src="{{ Vite::asset('resources/images/logo.png') }}" class="size-11" alt="">
                        <span class="leading-tight text-mw-navy">
                            <span class="block font-extrabold tracking-tight">Sekolah Maitreyawira</span>
                            <span class="block text-sm text-mw-navy/60">Tanjungpinang</span>
                        </span>
                    </a>

                    <h1 class="text-3xl font-extrabold tracking-tight text-mw-navy">Login</h1>
                    <p class="mt-2 text-sm text-mw-navy/60">Masuk ke panel sekolah dan portal calon siswa.</p>

                    <div class="mt-7">
                        @if(session('error'))
                            {{-- Error Alerts --}}
                            <div id="alert-1" class="mb-4 flex items-center rounded-2xl bg-red-50 p-4 text-sm text-red-800 ring-1 ring-red-200" role="alert">
                                <svg class="me-3 inline h-4 w-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                                </svg>
                                <span class="sr-only">Info</span>
                                <div>
                                    <span class="font-semibold">Gagal Login!</span> Cek kembali username dan password Anda.
                                </div>
                                <button type="button" class="-mx-1.5 -my-1.5 ms-auto inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 p-1.5 text-red-500 hover:bg-red-200 focus:ring-2 focus:ring-red-400" data-dismiss-target="#alert-1" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg class="h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                    </svg>
                                </button>
                            </div>
                        @endif
                        @if(request('username'))
                            <div class="mb-4 flex items-start gap-2 rounded-2xl bg-mw-sky p-3 text-xs text-mw-navy ring-1 ring-mw-blue/15">
                                <i class="material-icons-outlined !text-base text-mw-blue">info</i>
                                <div>
                                    <span class="font-bold">Akun Pendaftaran SPMB:</span> Username/NIS Anda telah terisi. Masukkan <strong>Password</strong> Anda (tanggal lahir: DDMMYYYY) untuk login.
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="grid w-full gap-5">
                                <div class="form-group">
                                    <label for="username" class="spmb-label">NIS / NIK Anda</label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5">
                                            <i class="material-icons-outlined text-mw-navy/40" style="font-size:20px">account_circle</i>
                                        </div>
                                        <input type="text" @class(['spmb-input !ps-11', 'is-error' => $errors->has('username')]) placeholder="Masukkan NIS (Siswa) atau NIK (Guru)" name="username" id="username" value="{{ old('username', request('username')) }}" autocomplete="username" />
                                    </div>
                                    @error('username')
                                        <p class="spmb-error"><span class="font-semibold">Perhatian!</span> Wajib Diisi</p>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password" class="spmb-label">Password</label>
                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5">
                                            <i class="material-icons-outlined text-mw-navy/40" style="font-size:20px">key</i>
                                        </div>
                                        <input type="password" @class(['spmb-input !ps-11', 'is-error' => $errors->has('password')]) placeholder="Masukkan Password Anda" name="password" id="password" autocomplete="current-password" />
                                    </div>
                                    @error('password')
                                        <p class="spmb-error"><span class="font-semibold">Perhatian!</span> Wajib Diisi</p>
                                    @enderror
                                </div>
                                <div class="form-group flex items-center">
                                    <input id="remember" name="remember" type="checkbox" value="on" class="size-4 rounded text-mw-blue">
                                    <label for="remember" class="ms-2 text-sm font-medium text-mw-navy">Ingat Saya</label>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit" class="spmb-btn-primary w-full">Login</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <a href="{{ route('home.index') }}" class="mt-10 inline-flex items-center gap-1.5 text-sm font-semibold text-mw-navy/60 hover:text-mw-navy">
                        <span class="material-icons-round !text-[18px]" aria-hidden="true">arrow_back</span> Kembali ke Website
                    </a>
                </div>
            </main>
        </div>
        <style>
            .login-slide { opacity: 0; transform: scale(1.06); transition: opacity 1.1s ease, transform 6s ease-out; }
            .login-slide.is-active { opacity: 1; transform: scale(1); }
            .login-dot[aria-selected="true"] .login-dot-bar { animation: login-progress var(--login-durasi, 6s) linear forwards; }
            .login-paused .login-dot[aria-selected="true"] .login-dot-bar { animation-play-state: paused; }
            @keyframes login-progress { to { width: 100%; } }
            @media (prefers-reduced-motion: reduce) {
                .login-slide { transition: opacity .3s ease; transform: none !important; }
                .login-dot[aria-selected="true"] .login-dot-bar { animation: none; width: 100%; }
            }
        </style>
        <script>
            // Ganti foto gedung otomatis tiap 6 detik; bisa dipilih lewat tombol nama gedung.
            (function () {
                var panel = document.getElementById('login-gedung');
                if (!panel) return;
                var aside = panel.parentElement;
                var slides = panel.querySelectorAll('.login-slide');
                var dots = aside.querySelectorAll('.login-dot');
                var durasi = 6000, aktif = 0, timer = null;
                var hemat = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                function tampil(i) {
                    aktif = (i + slides.length) % slides.length;
                    slides.forEach(function (s, n) { s.classList.toggle('is-active', n === aktif); });
                    dots.forEach(function (d, n) {
                        d.setAttribute('aria-selected', n === aktif ? 'true' : 'false');
                        var bar = d.querySelector('.login-dot-bar');
                        bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = '';
                    });
                }
                function mulai() { if (hemat) return; berhenti(); timer = setInterval(function () { tampil(aktif + 1); }, durasi); }
                function berhenti() { if (timer) clearInterval(timer); timer = null; }

                dots.forEach(function (d) {
                    d.addEventListener('click', function () { tampil(+d.dataset.goto); mulai(); });
                });
                aside.addEventListener('mouseenter', function () { berhenti(); aside.classList.add('login-paused'); });
                aside.addEventListener('mouseleave', function () { aside.classList.remove('login-paused'); tampil(aktif); mulai(); });
                document.addEventListener('visibilitychange', function () { document.hidden ? berhenti() : mulai(); });
                mulai();
            })();
        </script>
    </body>
</html>
