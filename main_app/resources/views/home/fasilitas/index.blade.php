@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/fasilitas.jpg')" title="Fasilitas" subtitle="Fasilitas Sekolah Maitreyawira Tanjungpinang" />

    {{-- Gedung sekolah --}}
    <section>
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:gap-16">
                <h2 class="mw-h3 lg:col-span-5">{{ Str::title('GEDUNG SEKOLAH MAITREYAWIRA') }}</h2>
                <p class="mw-body lg:col-span-7">
                    Sekolah Maitreyawira Tanjungpinang memiliki tiga bangunan megah yang dirancang khusus untuk mendukung proses pendidikan dari berbagai jenjang. Setiap gedung dialokasikan secara terpisah untuk tingkat pendidikan yang berbeda, mulai dari Playgroup dan Taman Kanak-Kanak (PGTK), Sekolah Dasar (SD), Sekolah Menengah Pertama (SMP), Sekolah Menegah Kejuruan (SMK) hingga Sekolah Menengah Atas (SMA) . Pembagian ruang yang terencana ini memungkinkan setiap jenjang mendapatkan lingkungan belajar yang aman, nyaman, dan sesuai dengan kebutuhan perkembangan peserta didik. Dengan fasilitas modern dan suasana yang mendukung pembelajaran holistik, ketiga gedung ini menjadi fondasi kuat dalam mewujudkan visi sekolah untuk membentuk manusia sejati, bajik, dan indah melalui pendidikan yang bermakna dan bernilai.
                </p>
            </div>
            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3 md:gap-6">
                @foreach ([
                    ['resources/images/school/fasilitas3.2.jpg', 'Jl. Ir. Sutami No.38, Tj. Pinang Timur, Kec. Bukit Bestari, Kota Tanjung Pinang, Kepulauan Riau 29122'],
                    ['resources/images/school/fasilitas3.1.jpg', 'Jl. Terimal Sei Carang Jl. Bintan Center, Air Raja, Kec. Tanjungpinang Tim., Kota Tanjung Pinang, Kepulauan Riau 29125'],
                    ['resources/images/school/fasilitas3.jpg', 'Perm Jalan Akasia No.66, Jl. Ir. Sutami, Tanjung Pinang Timur, Bukit Bestari, Tanjung Pinang City, Riau Islands 29122'],
                ] as [$foto, $alamat])
                    <figure>
                        <img src="{{ Vite::asset($foto) }}" class="aspect-[4/3] w-full rounded-3xl object-cover" alt="" loading="lazy" />
                        <figcaption class="mt-3 flex gap-3 text-sm/6 text-mw-navy/75 sm:mt-4 sm:text-[15px]/6">
                            <span class="material-icons-round shrink-0 text-mw-red" aria-hidden="true">pin_drop</span>
                            <span>{{ $alamat }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <x-feature-split tone="mist" :image="Vite::asset('resources/images/school/fasilitas4.jpeg')" title="Ruang Kelas Nyaman dan Mendukung Pembelajaran Aktif">
        Setiap ruang kelas di Sekolah Maitreyawira Tanjungpinang dirancang untuk menciptakan suasana belajar yang nyaman, aman, dan inspiratif bagi seluruh jenjang pendidikan. Seluruh ruang kelas telah dilengkapi dengan fasilitas penunjang seperti AC untuk menjaga kenyamanan suhu ruangan, pojok baca yang mendorong minat literasi sejak dini, serta perlengkapan pembelajaran modern lainnya. Penataan ruang yang rapi dan fungsional memberikan suasana kondusif bagi proses pembelajaran aktif dan menyenangkan. Kami percaya, lingkungan belajar yang baik akan turut membentuk karakter, kreativitas, dan semangat belajar siswa.
    </x-feature-split>

    <x-feature-split reverse :image="Vite::asset('resources/images/school/fasilitas2.jpg')" title="Lapangan Luas untuk Kegiatan Outdoor yang Aktif dan Sehat">
        Sekolah Maitreyawira Tanjungpinang menyediakan lapangan yang luas dan representatif sebagai sarana utama untuk menunjang berbagai aktivitas luar ruang. Lapangan ini digunakan untuk pelajaran olahraga, kegiatan ekstrakurikuler, hingga berbagai acara sekolah yang melibatkan partisipasi siswa secara aktif. Dengan ruang terbuka yang memadai, siswa memiliki kesempatan untuk bergerak bebas, berolahraga, serta mengembangkan keterampilan fisik dan sosial mereka dalam suasana yang sehat dan menyenangkan. Fasilitas ini menjadi bagian penting dalam mendukung pendidikan yang seimbang antara akademik dan non-akademik.
    </x-feature-split>

    <x-feature-split tone="mist" :image="Vite::asset('resources/images/school/fasilitas1.jpg')" title="Pembelajaran Interaktif dengan Infokus di Setiap Kelas">
        Sebagai upaya menghadirkan pembelajaran yang lebih interaktif dan menarik, setiap ruang kelas di Sekolah Maitreyawira Tanjungpinang, Seperti tingkatan SD, SMP dan SMK, telah dilengkapi dengan perangkat infokus (proyektor). Fasilitas ini memungkinkan guru menyampaikan materi pembelajaran secara visual dan multimedia, sehingga siswa lebih mudah memahami dan terlibat dalam proses belajar. Penggunaan infokus juga mendukung penerapan metode pembelajaran modern yang kreatif dan inovatif, sejalan dengan komitmen sekolah dalam menyediakan lingkungan belajar yang adaptif terhadap perkembangan teknologi pendidikan.
    </x-feature-split>

    <x-feature-split reverse :image="Vite::asset('resources/images/school/fasilitas3.jpeg')" title="Fasilitas Lengkap untuk Mendukung Tumbuh Kembang Siswa">
        Sekolah Maitreyawira Tanjungpinang tidak hanya menyediakan ruang kelas yang nyaman, tetapi juga dilengkapi dengan berbagai fasilitas pendukung lainnya untuk menunjang proses belajar dan perkembangan siswa secara menyeluruh. Tersedia laboratorium sebagai ruang eksplorasi sains dan teknologi, perpustakaan yang nyaman untuk menumbuhkan minat baca, serta kantin yang bersih dan sehat untuk memenuhi kebutuhan gizi harian siswa. Selain itu, tersedia juga area bermain yang aman dan menyenangkan, khususnya bagi siswa jenjang TK dan SD, sebagai bagian penting dari pembelajaran melalui aktivitas fisik dan sosial. Semua fasilitas ini dirancang untuk menciptakan lingkungan sekolah yang menyenangkan, edukatif, dan holistik.
    </x-feature-split>
@endsection
