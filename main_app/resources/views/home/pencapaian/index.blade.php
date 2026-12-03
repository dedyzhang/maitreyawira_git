@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/pencapaian.jpeg')" title="Pencapaian" subtitle="Pencapaian Sekolah Maitreyawira Tanjungpinang" />

    <x-photo-section title="Prestasi Akademik yang Konsisten" :photos="[
        ['src' => Vite::asset('resources/images/school/pencapaian1.jpg')],
        ['src' => Vite::asset('resources/images/school/pencapaian2.jpeg')],
        ['src' => Vite::asset('resources/images/school/pencapaian7.jpeg')],
        ['src' => Vite::asset('resources/images/school/pencapaian3.jpeg')],
    ]">
        Sekolah Maitreyawira Tanjungpinang telah membuktikan komitmennya dalam mencetak siswa berprestasi melalui capaian akademik yang membanggakan. Setiap tahunnya, siswa berhasil meraih peringkat tinggi dalam ujian sekolah maupun ujian nasional, serta memenangkan berbagai lomba akademik di tingkat kota, provinsi, bahkan nasional. Keberhasilan ini mencerminkan kualitas pengajaran yang solid dan strategi pembelajaran yang efektif.
    </x-photo-section>

    <x-photo-section tone="mist" title="Keberhasilan di Bidang Non-Akademik" :photos="[
        ['src' => Vite::asset('resources/images/school/pencapaian4.jpg'), 'pos' => 'object-[25%_50%]'],
        ['src' => Vite::asset('resources/images/school/pencapaian5.jpg')],
        ['src' => Vite::asset('resources/images/school/pencapaian6.jpg')],
        ['src' => Vite::asset('resources/images/school/pencapaian8.jpg')],
    ]">
        Tidak hanya unggul di bidang akademik, Sekolah Maitreyawira Tanjungpinang juga berprestasi di berbagai ajang non-akademik. Siswa-siswinya kerap menorehkan kemenangan dalam kompetisi seni, olahraga, dan keterampilan seperti lomba pidato, lomba musik, turnamen olahraga, hingga festival kreativitas. Pencapaian ini membuktikan bahwa sekolah memberikan perhatian seimbang antara kecerdasan intelektual dan pengembangan bakat.
    </x-photo-section>
@endsection
