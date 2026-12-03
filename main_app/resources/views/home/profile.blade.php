@extends('layouts.mainhome')

@section('container')
    @php
        if($sekolah !== null) {
            if($sekolah->profile != null && $sekolah->profile->jumlah_siswa != null) {
                $jumlah_siswa = unserialize($sekolah->profile->jumlah_siswa);
                $jumlah_siswa_perempuan = $jumlah_siswa['p'];
                $jumlah_siswa_laki = $jumlah_siswa['l'];
                $total_siswa = $jumlah_siswa_perempuan + $jumlah_siswa_laki;
            } else {
                $total_siswa = 0;
            }
            if($sekolah->profile != null && $sekolah->profile->jumlah_guru != null) {
                $jumlah_guru = unserialize($sekolah->profile->jumlah_guru);
                $jumlah_guru_perempuan = $jumlah_guru['p'];
                $jumlah_guru_laki = $jumlah_guru['l'];
                $total_guru = $jumlah_guru_perempuan + $jumlah_guru_laki;
            } else {
                $total_guru = 0;
            }
            if($sekolah->profile != null && $sekolah->profile->jumlah_guru_sertifikasi != null) {
                $sertifikasi = $sekolah->profile->jumlah_guru_sertifikasi;
            } else {
                $sertifikasi = 0;
            }
            if($sekolah->profile != null && $sekolah->profile->pendik_akhir_guru != null) {
                $pendik_akhir_guru = unserialize($sekolah->profile->pendik_akhir_guru);
                $pendik_akhir_smp = $pendik_akhir_guru['smp'];
                $pendik_akhir_sma = $pendik_akhir_guru['sma'];
                $pendik_akhir_s1 = $pendik_akhir_guru['s1'];
                $pendik_akhir_s2 = $pendik_akhir_guru['s2'];
                $total_pendik = $pendik_akhir_smp + $pendik_akhir_sma + $pendik_akhir_s1 + $pendik_akhir_s2;
            }
            if($sekolah->profile != null && $sekolah->profile->prestasi_akademik != null) {
                $prestasi_akademik = unserialize($sekolah->profile->prestasi_akademik);
                $prestasi_akademik_kota = $prestasi_akademik['kota'];
                $prestasi_akademik_provinsi = $prestasi_akademik['provinsi'];
                $prestasi_akademik_nasional = $prestasi_akademik['nasional'];
                $total_akademik = $prestasi_akademik_kota + $prestasi_akademik_provinsi + $prestasi_akademik_nasional;
            } else {
                $total_akademik = 0;
                $prestasi_akademik_kota = 0;
                $prestasi_akademik_provinsi = 0;
                $prestasi_akademik_nasional = 0;
            }
            if($sekolah->profile != null && $sekolah->profile->prestasi_non_akademik != null) {
                $prestasi_non_akademik = unserialize($sekolah->profile->prestasi_non_akademik);
                $prestasi_non_akademik_kota = $prestasi_non_akademik['kota'];
                $prestasi_non_akademik_provinsi = $prestasi_non_akademik['provinsi'];
                $prestasi_non_akademik_nasional = $prestasi_non_akademik['nasional'];
                $total_non_akademik = $prestasi_non_akademik_kota + $prestasi_non_akademik_provinsi + $prestasi_non_akademik_nasional;
            } else {
                $total_non_akademik = 0;
                $prestasi_non_akademik_kota = 0;
                $prestasi_non_akademik_provinsi = 0;
                $prestasi_non_akademik_nasional = 0;
            }
        }
        $kode = $sekolah->kode;
        // Warna aksen per jenjang (sama dengan label jenjang di beranda)
        if($kode == 'KBTK' || $kode == 'KBTKBC') {
            $tone = 'tone-kbtk';
        } else if($kode == 'SD' || $kode == 'SDBC') {
            $tone = 'tone-sd';
        } elseif($kode == 'SMP' || $kode == 'SMPBC') {
            $tone = 'tone-smp';
        } elseif($kode == 'SMA') {
            $tone = 'tone-sma';
        } else {
            $tone = 'tone-smk';
        }
        if($kode == 'KBTK') {
            $linkheader = Vite::asset('resources/images/profile/kbtk.jpeg');
        } else if($kode == 'KBTKBC') {
            $linkheader = Vite::asset('resources/images/profile/kbtkbc.jpg');
        } else if($kode == 'SD') {
            $linkheader = Vite::asset('resources/images/profile/sd.jpg');
        } else if($kode == 'SDBC') {
            $linkheader = Vite::asset('resources/images/profile/sdbc.jpeg');
        } else if($kode == 'SMP') {
            $linkheader = Vite::asset('resources/images/profile/smp.jpg');
        } else if($kode == 'SMPBC') {
            $linkheader = Vite::asset('resources/images/profile/smpbc.jpg');
        } else if($kode == 'SMA') {
            $linkheader = Vite::asset('resources/images/profile/sma.jpeg');
        } else if($kode == 'SMK') {
            $linkheader = Vite::asset('resources/images/profile/smk.jpg');
        };
        $profil = $sekolah->profile;
        $tanggalIzin = !empty($profil?->tanggal_izin_operasional) ? date('d F Y', strtotime($profil->tanggal_izin_operasional)) : '';
        $noImage = Vite::asset('resources/images/no_image.jpg');
    @endphp

    {{-- Headers Awal --}}
    <x-page-banner size="lg" :image="$linkheader" :title="$sekolah->nama" class="{{ $tone }}">
        <x-slot:before>
            <div class="mb-4 flex items-center gap-3 sm:mb-6 sm:gap-4">
                <img src="{{ Vite::asset('resources/images/logo_hitam_putih.svg') }}" class="w-11 invert sm:w-16 md:w-20" alt="">
                <p class="text-sm font-semibold text-white/85 sm:text-base md:text-xl">Sekolah Maitreyawira Tanjungpinang</p>
            </div>
        </x-slot:before>
    </x-page-banner>
    <div class="{{ $tone }} h-2 bg-[var(--tone)]"></div>

    {{-- Sambutan & deskripsi --}}
    <section>
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-6 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16 lg:px-8 lg:py-24">
            <h2 class="mw-h3 lg:col-span-5">Selamat Datang di {{ $sekolah->nama }}</h2>
            <div class="mw-prose lg:col-span-7 lg:text-lg">{!! $profil->deskripsi ?? '' !!}</div>
        </div>
    </section>

    <section class="bg-mw-mist">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16 lg:px-8 lg:py-24">
            @if ($profil != null && $profil->gambar_kepsek != null)
                <figure class="mx-auto w-full max-w-sm lg:col-span-5 lg:max-w-none">
                    <div class="relative">
                        <div class="{{ $tone }} absolute -bottom-4 -right-4 h-full w-full rounded-3xl bg-[var(--tone)]" aria-hidden="true"></div>
                        <img src="{{ asset('storage/kepsek/'.$profil->gambar_kepsek) }}" class="relative aspect-[4/5] w-full rounded-3xl object-cover" alt="" onerror="this.onerror=null;this.src='{{ $noImage }}'" />
                    </div>
                    @if ($profil->nama_kepsek)
                        <figcaption class="mt-8 text-center text-[15px] font-semibold text-mw-navy sm:mt-9 sm:text-base lg:text-left">{{ $profil->nama_kepsek }}</figcaption>
                    @endif
                </figure>
            @endif
            <div @class(['lg:col-span-7', 'lg:col-start-4 lg:col-span-6' => !($profil != null && $profil->gambar_kepsek != null)])>
                <h2 class="mw-h3">Kata Sambutan Kepala Sekolah</h2>
                <div class="mw-prose mt-6">
                    {!! $profil->kata_sambutan_kepsek ?? '' !!}
                </div>
            </div>
        </div>
    </section>

    {{-- Visi --}}
    <section>
        <div class="mx-auto max-w-5xl px-6 py-14 sm:py-20 text-center lg:px-8 lg:py-28">
            <p class="text-sm font-semibold text-mw-blue sm:text-lg md:text-xl">Visi Sekolah</p>
            <div class="mx-auto mt-5 max-w-4xl mw-display sm:mt-6">{!! $profil->visi_sekolah ?? '' !!}</div>
        </div>
    </section>

    {{-- Misi --}}
    <section class="bg-mw-sky">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-6 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16 lg:px-8 lg:py-24">
            <h2 class="mw-h3 lg:col-span-5">Misi Sekolah</h2>
            <div class="mw-prose lg:col-span-7 lg:text-lg">{!! $profil->misi_sekolah ?? '' !!}</div>
        </div>
    </section>

    {{-- Angka sekolah --}}
    <section class="relative overflow-hidden bg-mw-blue text-white">
        <x-logo-stars class="pointer-events-none absolute -right-6 -top-4 w-64 opacity-90 md:right-10 md:w-80" />
        <div class="relative mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-28">
            <h2 class="title-sentence mw-h2 text-white">SEKOLAH KITA </h2>
            <div class="mt-10 grid grid-cols-3 gap-3 sm:mt-14 sm:gap-8">
                <div class="reveal-250 flex flex-col items-center gap-3 text-center sm:items-start sm:gap-5 sm:text-left">
                    <x-blob-medallion color="yellow" icon="school" />
                    <div>
                        <p class="text-xs font-medium text-white/80 sm:text-lg">Jumlah Murid</p>
                        <p class="mw-stat">{{$total_siswa ?? 0}}</p>
                    </div>
                </div>
                <div class="reveal-500 flex flex-col items-center gap-3 text-center sm:items-start sm:gap-5 sm:text-left">
                    <x-blob-medallion color="blue" icon="person_4" />
                    <div>
                        <p class="text-xs font-medium text-white/80 sm:text-lg">Jumlah Guru</p>
                        <p class="mw-stat">{{ $total_guru ?? 0 }}</p>
                    </div>
                </div>
                <div class="reveal-750 flex flex-col items-center gap-3 text-center sm:items-start sm:gap-5 sm:text-left">
                    <x-blob-medallion color="red" icon="emoji_events" icon-size="!text-[30px] sm:!text-[50px] lg:!text-[64px]" />
                    <div>
                        <p class="text-xs font-medium text-white/80 sm:text-lg">Total Prestasi</p>
                        <p class="mw-stat">{{ ($total_akademik ?? 0) + ($total_non_akademik ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Profil sekolah --}}
    <section>
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <h2 class="title-sentence mw-h2">PROFIL SEKOLAH</h2>
            <div class="mt-12 grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    @php
                        $identitas = [
                            'Nama Sekolah' => $sekolah->nama ?? '',
                            'NSS Sekolah' => $profil->nss ?? '',
                            'NPSN Sekolah' => $profil->npsn ?? '',
                            'SK Izin Operasional' => $profil->sk_izin_operasional ?? '',
                            'Tanggal Izin Operasional' => $tanggalIzin,
                            'Akreditasi' => $profil->akreditasi ?? '',
                            'Nama Kepala Sekolah' => $profil->nama_kepsek ?? '',
                        ];
                        $alamat = [
                            'Alamat Jalan' => $profil->alamat_jalan ?? '',
                            'Kelurahan / Desa' => $profil->alamat_kelurahan ?? '',
                            'Kecamatan' => $profil->alamat_kecamatan ?? '',
                            'Kota' => $profil->alamat_kota ?? '',
                            'Provinsi' => $profil->alamat_provinsi ?? '',
                            'Kode Pos' => $profil->alamat_kode_pos ?? '',
                        ];
                    @endphp
                    <dl class="divide-y divide-mw-navy/8 rounded-3xl bg-white px-6 ring-1 ring-mw-navy/10 sm:px-8">
                        @foreach ($identitas as $label => $nilai)
                            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-[13rem_1fr] sm:gap-6">
                                <dt class="text-sm text-mw-navy/60 sm:text-[15px]">{{ $label }}</dt>
                                <dd class="text-[15px] font-semibold text-mw-navy sm:text-base">{{ $nilai }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <h3 class="mt-8 mb-3 text-base font-extrabold text-mw-navy sm:mt-10 sm:mb-4 sm:text-lg">Alamat Sekolah</h3>
                    <dl class="divide-y divide-mw-navy/8 rounded-3xl bg-white px-6 ring-1 ring-mw-navy/10 sm:px-8">
                        @foreach ($alamat as $label => $nilai)
                            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-[13rem_1fr] sm:gap-6">
                                <dt class="text-sm text-mw-navy/60 sm:text-[15px]">{{ $label }}</dt>
                                <dd class="text-[15px] font-semibold text-mw-navy sm:text-base">{{ $nilai }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
                <div class="lg:col-span-5">
                    @if ($profil != null && $profil->gambar_sekolah != null)
                        <div class="relative mx-auto max-w-sm lg:sticky lg:top-28 lg:max-w-none">
                            <div class="{{ $tone }} absolute inset-0 -rotate-3 rounded-3xl bg-[var(--tone)]" aria-hidden="true"></div>
                            <img src="{{ asset('storage/sekolah/'.$profil->gambar_sekolah) }}" class="relative aspect-[4/5] w-full rounded-3xl object-cover" alt="" onerror="this.onerror=null;this.src='{{ $noImage }}'">
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if (!empty($profil?->maps))
        <section class="mx-auto max-w-7xl px-6 pb-14 sm:pb-20 lg:px-8 lg:pb-24">
            <div class="map-embed overflow-hidden rounded-3xl ring-1 ring-mw-navy/10">
                {!! $profil->maps !!}
            </div>
        </section>
    @endif

    {{-- Grafik --}}
    <section class="bg-mw-mist">
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 ring-1 ring-mw-navy/8">
                    <p class="text-center text-sm font-bold text-mw-navy sm:text-base">Jumlah Guru Berdasarkan Persentase Jenis Kelamin</p>
                    <div id="chart-guru" class="mt-6"></div>
                </div>
                <div class="rounded-3xl bg-white p-6 ring-1 ring-mw-navy/8">
                    <p class="text-center text-sm font-bold text-mw-navy sm:text-base">Jumlah Guru Berdasarkan Persentase Guru BerSertifikasi</p>
                    <div id="chart-sertifikasi" class="mt-6"></div>
                </div>
                <div class="rounded-3xl bg-white p-6 ring-1 ring-mw-navy/8">
                    <p class="text-center text-sm font-bold text-mw-navy sm:text-base">Jumlah Guru Berdasarkan Persentase Pendidikan Terakhir</p>
                    <div id="chart-pendik" class="mt-6"></div>
                </div>
                <div class="rounded-3xl bg-white p-6 ring-1 ring-mw-navy/8 md:col-span-3">
                    <p class="text-center text-sm font-bold text-mw-navy sm:text-base">Jumlah Prestasi Akademi Berdasarkan Tingkatan</p>
                    <div id="chart-akademik" class="mx-auto mt-6 max-w-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Kami --}}
    <x-news-section :berita="$berita" :show-badge="false" />

    <script type="module">
        const font = { fontFamily: '"Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif', foreColor: '#0a2558' };
        const legend = { position: 'bottom', fontSize: '14px' };
        var options = {
            chart: {
                width: '100%',
                type: 'pie',
                ...font
            },
            legend,
            series: [{{ $jumlah_guru_laki ?? '' }},{{ $jumlah_guru_perempuan ?? '' }}],
            labels: ['Laki-laki','Perempuan'],
            colors: ['#2a7de1','#e0371f']
        }
        var options2 = {
            chart: {
                width: '100%',
                type: 'pie',
                ...font
            },
            legend,
            series: [{{$sertifikasi}},{{ $total_guru - $sertifikasi }}],
            labels: ['Sudah','Belum'],
            colors: ['#0f3d99','#f5b819']
        }
        var options3 = {
            chart: {
                width: '100%',
                type: 'pie',
                ...font
            },
            legend,
            series: [{{ $pendik_akhir_smp ?? '' }},{{ $pendik_akhir_sma ?? '' }},{{ $pendik_akhir_s1 ?? '' }},{{ $pendik_akhir_s2 ?? '' }}],
            labels: ['SMP','SMA/K','Sarjana','Master'],
            colors: ['#e0371f','#f5b819','#2a7de1','#0a2558']
        }
        var options4 = {
            chart : {
                type: 'bar',
                height: 320,
                toolbar: { show: false },
                ...font
            },
            legend,
            plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
            series: [{
                name: 'Akademik',
                data: [{{ $prestasi_akademik_kota.",".$prestasi_akademik_provinsi.",".$prestasi_akademik_nasional }}]
            },{
                name: 'Non Akademik',
                data: [{{ $prestasi_non_akademik_kota.",".$prestasi_non_akademik_provinsi.",".$prestasi_non_akademik_nasional }}]
            }
            ],
            colors: ['#0f3d99','#f5b819'],
            xaxis: {
                categories: ['Kota','Provinsi','Nasional']
            }
        }

        var chart = new ApexCharts(document.querySelector("#chart-guru"), options);
        var chart2 = new ApexCharts(document.querySelector("#chart-sertifikasi"), options2);
        var chart3 = new ApexCharts(document.querySelector("#chart-pendik"), options3).render();
        var chart4 = new ApexCharts(document.querySelector("#chart-akademik"), options4).render();

        chart.render();
        chart2.render();
    </script>
@endsection