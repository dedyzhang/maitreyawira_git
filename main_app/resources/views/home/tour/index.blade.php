@extends('layouts.mainhome')

@section('container')
    @php
        // Titik tur: foto & keterangan diambil dari halaman Fasilitas
        $titikTur = [
            [
                'foto' => 'resources/images/school/fasilitas3.2.jpg',
                'judul' => 'Gedung Sekolah Jl. Ir. Sutami',
                'teks' => 'Sekolah Maitreyawira Tanjungpinang memiliki tiga bangunan megah yang dirancang khusus untuk mendukung proses pendidikan dari berbagai jenjang.',
                'alamat' => 'Jl. Ir. Sutami No.38, Tj. Pinang Timur, Kec. Bukit Bestari, Kota Tanjung Pinang, Kepulauan Riau 29122',
            ],
            [
                'foto' => 'resources/images/school/fasilitas3.1.jpg',
                'judul' => 'Gedung Sekolah Bintan Center',
                'teks' => 'Setiap gedung dialokasikan secara terpisah untuk tingkat pendidikan yang berbeda, mulai dari Playgroup dan Taman Kanak-Kanak (PGTK), Sekolah Dasar (SD), Sekolah Menengah Pertama (SMP), Sekolah Menegah Kejuruan (SMK) hingga Sekolah Menengah Atas (SMA).',
                'alamat' => 'Jl. Terimal Sei Carang Jl. Bintan Center, Air Raja, Kec. Tanjungpinang Tim., Kota Tanjung Pinang, Kepulauan Riau 29125',
            ],
            [
                'foto' => 'resources/images/school/fasilitas3.jpg',
                'judul' => 'Gedung Sekolah Jalan Akasia',
                'teks' => 'Pembagian ruang yang terencana ini memungkinkan setiap jenjang mendapatkan lingkungan belajar yang aman, nyaman, dan sesuai dengan kebutuhan perkembangan peserta didik.',
                'alamat' => 'Perm Jalan Akasia No.66, Jl. Ir. Sutami, Tanjung Pinang Timur, Bukit Bestari, Tanjung Pinang City, Riau Islands 29122',
            ],
            [
                'foto' => 'resources/images/school/fasilitas4.jpeg',
                'judul' => 'Ruang Kelas Nyaman dan Mendukung Pembelajaran Aktif',
                'teks' => 'Seluruh ruang kelas telah dilengkapi dengan fasilitas penunjang seperti AC untuk menjaga kenyamanan suhu ruangan, pojok baca yang mendorong minat literasi sejak dini, serta perlengkapan pembelajaran modern lainnya.',
            ],
            [
                'foto' => 'resources/images/school/fasilitas1.jpg',
                'judul' => 'Pembelajaran Interaktif dengan Infokus di Setiap Kelas',
                'teks' => 'Setiap ruang kelas di Sekolah Maitreyawira Tanjungpinang, Seperti tingkatan SD, SMP dan SMK, telah dilengkapi dengan perangkat infokus (proyektor).',
            ],
            [
                'foto' => 'resources/images/school/fasilitas2.jpg',
                'judul' => 'Lapangan Luas untuk Kegiatan Outdoor yang Aktif dan Sehat',
                'teks' => 'Lapangan ini digunakan untuk pelajaran olahraga, kegiatan ekstrakurikuler, hingga berbagai acara sekolah yang melibatkan partisipasi siswa secara aktif.',
            ],
            [
                'foto' => 'resources/images/school/fasilitas3.jpeg',
                'judul' => 'Fasilitas Lengkap untuk Mendukung Tumbuh Kembang Siswa',
                'teks' => 'Tersedia laboratorium sebagai ruang eksplorasi sains dan teknologi, perpustakaan yang nyaman untuk menumbuhkan minat baca, serta kantin yang bersih dan sehat untuk memenuhi kebutuhan gizi harian siswa.',
            ],
        ];
    @endphp

    <x-page-banner :image="Vite::asset('resources/images/smp.jpg')" title="School Tour" subtitle="Keliling Sekolah Maitreyawira Tanjungpinang" />

    <section class="bg-mw-mist">
        <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
            <ol class="tour-list">
                @foreach ($titikTur as $i => $t)
                    <li class="tour-stop">
                        <span class="tour-number" aria-hidden="true">{{ $i + 1 }}</span>
                        <article class="overflow-hidden rounded-3xl bg-white ring-1 ring-mw-navy/8 sm:grid sm:grid-cols-5">
                            <img src="{{ Vite::asset($t['foto']) }}" class="aspect-[4/3] w-full object-cover sm:col-span-2 sm:aspect-auto sm:h-full" alt="" loading="lazy">
                            <div class="p-5 sm:col-span-3 sm:p-7">
                                <p class="text-xs font-bold text-mw-blue sm:text-sm">Titik {{ $i + 1 }} dari {{ count($titikTur) }}</p>
                                <h2 class="mt-1.5 text-base/snug font-extrabold tracking-tight text-mw-navy sm:text-xl/snug">{{ $t['judul'] }}</h2>
                                <p class="mt-2 text-sm/6 text-mw-navy/75 sm:mt-3 sm:text-[15px]/7">{{ $t['teks'] }}</p>
                                @isset($t['alamat'])
                                    <p class="mt-3 flex gap-2 text-[13px]/5 text-mw-navy/70 sm:text-sm/6">
                                        <span class="material-icons-round !text-[18px] text-mw-red" aria-hidden="true">pin_drop</span>
                                        <span>{{ $t['alamat'] }}</span>
                                    </p>
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($t['alamat']) }}" target="_blank" rel="noopener" class="mt-3 inline-block text-sm font-bold text-mw-blue underline decoration-mw-gold decoration-2 underline-offset-4 hover:text-mw-navy">Buka di Google Maps</a>
                                @endisset
                            </div>
                        </article>
                    </li>
                @endforeach
            </ol>

            <div class="relative mt-10 overflow-hidden rounded-3xl bg-mw-blue px-5 py-10 text-center text-white sm:mt-14 sm:px-12 sm:py-14">
                <x-logo-stars class="pointer-events-none absolute -right-8 -top-6 w-48 opacity-80 sm:w-56" />
                <h2 class="relative mw-h3 text-white">Ingin Melihat Sekolah Secara Langsung?</h2>
                <div class="relative mt-6 flex flex-col justify-center gap-3 sm:mt-8 sm:flex-row">
                    <a href="{{ route('home.kontak') }}" class="btn-gold !px-6 !py-3.5 sm:!text-base">Hubungi Kami</a>
                    <a href="{{ route('home.spmb.index') }}" class="inline-flex items-center justify-center rounded-full border-[1.5px] border-white/70 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white hover:text-mw-navy sm:text-base">Info SPMB</a>
                </div>
            </div>
        </div>
    </section>
@endsection
