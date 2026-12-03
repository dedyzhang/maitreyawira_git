@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/keunggulan.jpeg')" title="Keunggulan" subtitle="Keunggulan Sekolah Maitreyawira Tanjungpinang" />

    <x-photo-section title="Keunggulan Akademik dan Kurikulum" :photos="[
        ['src' => Vite::asset('resources/images/school/keunggulan1.jpg')],
        ['src' => Vite::asset('resources/images/school/keunggulan2.jpeg')],
        ['src' => Vite::asset('resources/images/school/keunggulan3.jpeg')],
        ['src' => Vite::asset('resources/images/school/keunggulan4.jpg')],
    ]">
        Sekolah Maitreyawira Tanjungpinang mengedepankan kualitas akademik melalui penerapan kurikulum nasional yang dikembangkan secara holistik dan kontekstual. Didukung oleh tenaga pendidik yang kompeten dan fasilitas pembelajaran modern seperti infokus di kelas, proses belajar mengajar menjadi lebih interaktif dan bermakna. Selain itu, sekolah juga menerapkan kurikulum tambahan seperti Bahasa Mandarin sebagai bagian dari penguatan kemampuan bahasa asing dan wawasan multikultural siswa. Kami mengintegrasikan pembelajaran berbasis nilai, karakter, dan teknologi digital untuk membentuk peserta didik yang cakap, berkarakter, dan siap menghadapi tantangan masa depan.
    </x-photo-section>

    <x-feature-split tone="sky" :image="Vite::asset('resources/images/school/keunggulan6.jpg')" title="Pembelajaran Berbasis Learning Management System (LMS)">
        Beberapa Tingkat di Sekolah Maitreyawira Tanjungpinang menerapkan sistem pembelajaran digital melalui platform Learning Management System (LMS) yang memudahkan interaksi antara guru dan siswa di dalam maupun di luar kelas. Dengan LMS, proses pembelajaran menjadi lebih terstruktur, fleksibel, dan terdokumentasi, serta memungkinkan siswa mengakses materi, tugas, dan evaluasi secara mandiri kapan saja. Inovasi ini mendukung terciptanya pembelajaran yang efektif, modern, dan adaptif terhadap perkembangan teknologi.
    </x-feature-split>

    <x-photo-section title="Kegiatan Observasi ke Instansi Pembelajaran Nyata" :photos="[
        ['src' => Vite::asset('resources/images/school/keunggulan7.jpg'), 'pos' => 'object-[25%_50%]'],
        ['src' => Vite::asset('resources/images/school/keunggulan8.jpg')],
        ['src' => Vite::asset('resources/images/school/keunggulan9.jpg')],
        ['src' => Vite::asset('resources/images/school/keunggulan10.jpeg')],
    ]">
        Sekolah Maitreyawira Tanjungpinang secara berkala melaksanakan kegiatan observasi ke berbagai instansi pembelajaran nyata seperti museum, pusat budaya, institusi pemerintahan, dan tempat bersejarah. Melalui kegiatan ini, siswa memperoleh pengalaman langsung yang memperkaya pemahaman mereka terhadap materi pelajaran sekaligus menumbuhkan rasa ingin tahu, kepedulian sosial, dan kemampuan berpikir kritis. Pembelajaran di luar kelas ini menjadi bagian penting dalam membentuk siswa yang aktif, berwawasan luas, dan siap menghadapi dunia nyata.
    </x-photo-section>

    <x-photo-section tone="mist" title="Tenaga Pendidik yang Kompeten dan Profesional" :photos="[
        ['src' => Vite::asset('resources/images/school/keunggulan5.jpg'), 'pos' => 'object-[60%_50%]'],
        ['src' => Vite::asset('resources/images/school/keunggulan11.jpg')],
        ['src' => Vite::asset('resources/images/school/keunggulan12.jpeg')],
        ['src' => Vite::asset('resources/images/school/keunggulan13.jpeg')],
    ]">
        Sekolah Maitreyawira Tanjungpinang didukung oleh tenaga pendidik yang kompeten dan profesional di bidangnya masing-masing. Para guru tidak hanya memiliki latar belakang pendidikan yang sesuai, tetapi juga terus mengembangkan diri melalui pelatihan, sertifikasi, dan penguasaan metode pembelajaran terkini. Dengan dedikasi dan keahlian yang dimiliki, para guru mampu menciptakan suasana belajar yang inspiratif, membimbing siswa meraih prestasi optimal, serta membentuk karakter yang bajik dan unggul.
    </x-photo-section>
@endsection
