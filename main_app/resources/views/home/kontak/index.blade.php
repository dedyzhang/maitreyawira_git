@extends('layouts.mainhome')

@section('container')
    @php
        $alamatUtama = 'Gedung Sekolah Maitreyawira Tanjungpinang, Jl. Ir Sutami No 38, Bukit Bestari, Tanjungpinang, Kepulauan Riau, Indonesia';
        $gedung = [
            ['nama' => 'Gedung Jl. Ir. Sutami', 'alamat' => 'Jl. Ir. Sutami No.38, Tj. Pinang Timur, Kec. Bukit Bestari, Kota Tanjung Pinang, Kepulauan Riau 29122'],
            ['nama' => 'Gedung Bintan Center', 'alamat' => 'Jl. Terimal Sei Carang Jl. Bintan Center, Air Raja, Kec. Tanjungpinang Tim., Kota Tanjung Pinang, Kepulauan Riau 29125'],
            ['nama' => 'Gedung Jalan Akasia', 'alamat' => 'Perm Jalan Akasia No.66, Jl. Ir. Sutami, Tanjung Pinang Timur, Bukit Bestari, Tanjung Pinang City, Riau Islands 29122'],
        ];
        $tone = fn ($kode) => match (true) {
            str_starts_with($kode, 'KBTK') => ['tone-kbtk', 'KB/TK'],
            str_starts_with($kode, 'SD') => ['tone-sd', 'SD'],
            str_starts_with($kode, 'SMP') => ['tone-smp', 'SMP'],
            str_starts_with($kode, 'SMA') => ['tone-sma', 'SMA'],
            default => ['tone-smk', 'SMK'],
        };
        // Nomor untuk tautan WhatsApp: 08xx -> 628xx
        $nomorWa = function ($nomor) {
            $angka = preg_replace('/\D/', '', (string) $nomor);
            if (str_starts_with($angka, '0')) {
                $angka = '62'.substr($angka, 1);
            }
            return (str_starts_with($angka, '628') && strlen($angka) >= 10) ? $angka : null;
        };
        $peta = fn ($alamat) => 'https://www.google.com/maps/search/?api=1&query='.urlencode($alamat);
    @endphp

    <x-page-banner :image="Vite::asset('resources/images/school/fasilitas3.2.jpg')" title="Kontak Kami" subtitle="Hubungi Sekolah Maitreyawira Tanjungpinang" />

    {{-- Alamat & peta --}}
    <section>
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-24">
            <div class="lg:col-span-5">
                <h2 class="mw-h3">Alamat Sekolah</h2>
                <p class="mt-4 flex gap-3 text-[15px]/7 text-mw-navy/80 sm:text-base/7">
                    <span class="material-icons-round shrink-0 text-mw-red" aria-hidden="true">pin_drop</span>
                    <span>{{ $alamatUtama }}</span>
                </p>
                <h3 class="mt-8 text-base font-extrabold text-mw-navy sm:text-lg">Lokasi Gedung</h3>
                <ul class="mt-3 divide-y divide-mw-navy/8 rounded-2xl bg-mw-mist px-5">
                    @foreach ($gedung as $g)
                        <li class="py-4">
                            <p class="text-sm font-bold text-mw-navy sm:text-[15px]">{{ $g['nama'] }}</p>
                            <p class="mt-1 text-[13px]/5 text-mw-navy/70 sm:text-sm/6">{{ $g['alamat'] }}</p>
                            <a href="{{ $peta($g['alamat']) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm font-bold text-mw-blue underline decoration-mw-gold decoration-2 underline-offset-4 hover:text-mw-navy">Buka di Google Maps</a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-7">
                <div class="map-embed map-embed-fill h-full min-h-[380px] overflow-hidden rounded-3xl ring-1 ring-mw-navy/10">
                    <iframe src="https://www.google.com/maps?q={{ urlencode('Jl. Ir. Sutami No.38, Bukit Bestari, Tanjungpinang, Kepulauan Riau') }}&output=embed" title="Peta lokasi Sekolah Maitreyawira Tanjungpinang" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- Kontak tiap unit sekolah --}}
    @if ($sekolah->isNotEmpty())
        <section class="bg-mw-mist">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
                <h2 class="mw-h3">Kontak Unit Sekolah</h2>
                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                    @foreach ($sekolah as $s)
                        @php([$kelasTone, $jenjang] = $tone($s->kode))
                        <article class="flex flex-col rounded-3xl bg-white p-5 ring-1 ring-mw-navy/8 sm:p-6 {{ $kelasTone }}">
                            <div class="flex items-center gap-3">
                                <span class="school-level !h-11 !min-w-11 !text-sm" aria-hidden="true">{{ $jenjang }}</span>
                                <h3 class="text-[15px]/snug font-extrabold text-mw-navy sm:text-base/snug">{{ $s->nama }}</h3>
                            </div>
                            <dl class="mt-5 space-y-3 text-sm">
                                @if ($s->alamat)
                                    <div class="flex gap-3">
                                        <dt class="material-icons-round !text-[20px] text-mw-navy/40" aria-label="Alamat">location_on</dt>
                                        <dd class="text-mw-navy/80">{{ $s->alamat }}</dd>
                                    </div>
                                @endif
                                @if ($s->contact)
                                    <div class="flex gap-3">
                                        <dt class="material-icons-round !text-[20px] text-mw-navy/40" aria-label="Telepon">call</dt>
                                        <dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $s->contact) }}" class="font-semibold text-mw-navy hover:text-mw-blue">{{ $s->contact }}</a></dd>
                                    </div>
                                @endif
                                @if ($s->email)
                                    <div class="flex gap-3">
                                        <dt class="material-icons-round !text-[20px] text-mw-navy/40" aria-label="Email">mail</dt>
                                        <dd class="min-w-0 break-words"><a href="mailto:{{ $s->email }}" class="font-semibold text-mw-navy hover:text-mw-blue">{{ $s->email }}</a></dd>
                                    </div>
                                @endif
                            </dl>
                            @if ($wa = $nomorWa($s->contact))
                                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="mt-5 inline-flex items-center justify-center gap-2 rounded-full bg-[#1f9d55] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#178246]">
                                    <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i> Chat WhatsApp
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
