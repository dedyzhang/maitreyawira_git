@extends('layouts.main')

@section('container')
    {{-- Sambutan --}}
    <section class="relative overflow-hidden rounded-[1.5rem] bg-mw-navy px-6 py-7 text-white sm:px-8 sm:py-9">
        <x-logo-stars class="pointer-events-none absolute -right-8 -top-6 w-36 opacity-90 sm:right-4 sm:w-44 lg:w-52" />
        <div class="relative max-w-2xl pr-16 sm:pr-44 lg:pr-56">
            <p class="text-sm font-semibold text-mw-gold">Halaman Utama Aplikasi</p>
            <h1 class="mt-1.5 text-[clamp(1.375rem,1rem+1.4vw,2rem)] font-extrabold leading-tight tracking-tight">Selamat Datang, {{ $user->name }}</h1>
            <p class="mt-2 text-sm/6 text-white/70 sm:text-[15px]">Selamat Datang di aplikasi Maitreyawira Tanjungpinang</p>
            @isset($unit)
                <p class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90">
                    <span class="material-icons-round !text-[16px]" aria-hidden="true">apartment</span>{{ $unit->nama }}
                </p>
            @endisset
        </div>
    </section>

    {{-- Ringkasan & pintasan untuk admin --}}
    @isset($ringkasan)
        <section class="mt-4 grid grid-cols-3 gap-3 sm:mt-6 sm:gap-4">
            @foreach ([
                ['route' => 'berita.index', 'ikon' => 'newspaper', 'angka' => $ringkasan['berita'], 'ket' => 'Berita terbit'],
                ['route' => 'lowongan.index', 'ikon' => 'work_outline', 'angka' => $ringkasan['lowongan'], 'ket' => 'Lowongan dibuka'],
                ['route' => 'spmb.index', 'ikon' => 'groups', 'angka' => $ringkasan['pendaftar'], 'ket' => 'Pendaftar SPMB'],
            ] as $r)
                <a href="{{ route($r['route']) }}" class="admin-card group block !p-3.5 transition hover:-translate-y-0.5 sm:!p-5">
                    <span class="flex items-center justify-between">
                        <span class="grid size-9 place-items-center rounded-xl bg-mw-sky text-mw-blue sm:size-11 sm:rounded-2xl">
                            <span class="material-icons-round !text-[20px] sm:!text-[24px]" aria-hidden="true">{{ $r['ikon'] }}</span>
                        </span>
                        <span class="material-icons-round hidden text-mw-navy/30 transition group-hover:translate-x-0.5 group-hover:text-mw-blue sm:block" aria-hidden="true">arrow_forward</span>
                    </span>
                    <span class="mt-3 block text-2xl font-extrabold tracking-tight text-mw-navy sm:mt-4 sm:text-3xl">{{ $r['angka'] }}</span>
                    <span class="mt-0.5 block text-xs/snug font-semibold text-mw-navy/60 sm:text-sm">{{ $r['ket'] }}</span>
                </a>
            @endforeach
        </section>

        <section class="admin-card mt-6">
            <h2 class="text-base font-extrabold text-mw-navy">Aksi Cepat</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('berita.create') }}" class="inline-flex items-center gap-2 rounded-full bg-mw-gold px-4 py-2 text-sm font-bold text-mw-navy hover:bg-[#ffcb3d]"><span class="material-icons-round !text-[18px]" aria-hidden="true">add</span>Tambah Berita</a>
                <a href="{{ route('lowongan.create') }}" class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-mw-navy/15 px-4 py-2 text-sm font-bold text-mw-navy hover:border-mw-navy/35"><span class="material-icons-round !text-[18px]" aria-hidden="true">add</span>Tambah Lowongan</a>
                <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-mw-navy/15 px-4 py-2 text-sm font-bold text-mw-navy hover:border-mw-navy/35"><span class="material-icons-round !text-[18px]" aria-hidden="true">edit</span>Ubah Profil Sekolah</a>
                <a href="{{ route('spmb.settings.index') }}" class="inline-flex items-center gap-2 rounded-full border-[1.5px] border-mw-navy/15 px-4 py-2 text-sm font-bold text-mw-navy hover:border-mw-navy/35"><span class="material-icons-round !text-[18px]" aria-hidden="true">tune</span>Setting SPMB</a>
            </div>
            @if ($ringkasan['berita_terbaru'])
                <p class="mt-5 border-t border-mw-navy/8 pt-4 text-sm text-mw-navy/65">
                    Berita terakhir: <a href="{{ route('home.berita.show', $ringkasan['berita_terbaru']->uuid) }}" target="_blank" rel="noopener" class="font-semibold text-mw-blue hover:text-mw-navy">{{ Str::limit($ringkasan['berita_terbaru']->judul, 70) }}</a>
                    ({{ date('d M Y', strtotime($ringkasan['berita_terbaru']->tanggal)) }})
                </p>
            @endif
        </section>
    @endisset

    @if (session('success') || Auth::user()->token == 1)
    <div class="admin-card mt-6">
        <div>
            <div class="grid grid-cols-1 sm:grid-cols-6">
                @if(session('success'))
                    <div class="col-span-6 mt-3 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
                        <span class="material-icons-round !text-[20px] text-emerald-500" aria-hidden="true">check_circle</span>
                        <p><span class="font-bold">Sukses!</span> {{ session('success') }}</p>
                    </div>
                @endif
                @if (Auth::user()->token == 1)
                    <div class="col-span-6 mt-3 flex items-start gap-3 rounded-xl bg-mw-gold-soft px-4 py-3 text-sm text-mw-navy">
                        <span class="material-icons-round !text-[20px] text-amber-600" aria-hidden="true">shield</span>
                        <p>Untuk Keamanan Aplikasi, Silahkan Ganti Password dengan minimal Huruf 8 Karakter dan gabungan dari Huruf Kapital, Angka dan Simbol</p>
                    </div>
                    <form method="post" action="{{ route('user.gantiPassword') }}" class="col-span-6 mt-5 lg:col-span-4">
                        @csrf()
                        <div class="admin-fields cols-2">
                            <x-form.field name="password" type="password" label="Password Baru" placeholder="Masukkan Password Baru" autocomplete="new-password" pesan="server" />
                            <x-form.field name="confirm-password" type="password" label="Konfirmasi password Baru" placeholder="Masukkan Kembali Password Baru Diatas" autocomplete="new-password" pesan="server" />
                        </div>
                        <div class="admin-actions mt-5">
                            <button type="submit" name="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">lock_reset</span>Simpan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endif
    @if ($user->access == 'siswa')
        <div class="grid grid-col-1 md:grid-cols-2 lg:grid-cols-2 mt-5 gap-5">
            @if ($spmb_siswa)
            <div class="col-span-1 md:col-span-2">
                <div class="rounded-lg bg-white shadow-md p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-l-4 border-emerald-600">
                    <div>
                        <h5 class="text-base font-bold text-gray-900">Formulir & Bukti Pendaftaran SPMB</h5>
                        <p class="text-sm text-gray-600 mt-1">Anda dapat mencetak formulir biodata pendaftaran dan bukti persetujuan surat pernyataan resmi kapan saja.</p>
                        <p class="text-xs text-emerald-700 font-medium mt-1">
                            Nomor Pendaftaran: <b>{{ $spmb_siswa->nis }}</b> | Gelombang: <b>{{ $spmb_siswa->gelombang }}</b>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="{{ route('spmb.siswa.cetak.biodata', $spmb_siswa->uuid) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm px-4 py-2.5 rounded-lg flex items-center gap-2 shadow transition">
                            <span class="material-icons-round text-base">print</span>
                            <span>Cetak Biodata</span>
                        </a>
                        @if ($spmb_siswa->pernyataan_setuju || !empty($spmb_siswa->isi_pernyataan))
                            <a href="{{ route('spmb.siswa.cetak.pernyataan', $spmb_siswa->uuid) }}" target="_blank" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm px-4 py-2.5 rounded-lg flex items-center gap-2 shadow transition">
                                <span class="material-icons-round text-base">description</span>
                                <span>Cetak Pernyataan</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            <div class="col-span-1">
                <div class="rounded-lg bg-white shadow-md p-5">
                    <p class="text-base"><b>Status Upload Berkas</b></p>
                    <div>
                        <div>
                            <div class="flex flex-col md:grid grid-cols-12 text-gray-50">
                                @foreach ($berkas_w as $berkas)
                                    @php
                                        $nama_berkas = $berkas['nama_berkas'];
                                        $find = current(array_filter($berkas_siswa,function($item) use ($nama_berkas) {
                                            return $item['nama_berkas'] == $nama_berkas;
                                        }));

                                        if($find != null) {
                                            $found = true;
                                        } else {
                                            $found = false;
                                        }
                                    @endphp
                                    <div class="flex md:contents">
                                        <div class="col-start-1 col-end-2 mr-10 md:mx-auto relative">
                                            <div class="h-full w-6 flex items-center justify-center">
                                            <div class="h-full w-1 @if($found) bg-green-500 @else bg-red-400 @endif pointer-events-none"></div>
                                            </div>
                                            <div class="w-6 h-6 absolute top-1/2 -mt-3 rounded-full @if($found) bg-green-500 @else bg-red-400 @endif shadow text-center">
                                                @if($found)
                                                    <span class="material-icons-round" style="font-size: 22px; margin-top:2px; margin-left:-1px">check_circle</span>
                                                @else
                                                    <span class="material-icons-round" style="font-size: 22px; margin-top:2px; margin-left:-1px">close</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="@if($found) bg-green-500 @else bg-red-400 @endif col-start-2 col-end-12 py-2 px-4 rounded-xl my-3 mr-auto shadow-md w-full">
                                            <h3 class="font-semibold text-base mb-1">{{$berkas['nama_berkas']}}</h3>
                                            <p class="leading-tight text-justify w-full">
                                                @if($found) Sudah Diunggah/Upload @else Belum Terunggah/Upload @endif
                                            </p>
                                        </div>
                                    </div>    
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if ($spmb_siswa->keterangan != null && $spmb_siswa->keterangan == 1)
                @php
                    $dataSiswa = unserialize($spmb_siswa->biodata);
                @endphp
                <div class="rounded-lg bg-white shadow-md p-5">
                    <h5 class="text-base"><b>Hasil SPMB</b></h5>
                    <p>Dengan hormat,</p>
                    <p class="text-justify">Berdasarkan hasil seleksi Sistem Penerimaan Murid Baru (SPMB) {{$sekolah->nama}}</p>
                    <ul class="mt-2 list-disc list-inside">
                        <li>Nama Siswa : {{$dataSiswa['nama']}}</li>
                        <li>NIS Pendaftaran : {{$spmb_siswa->nis}}</li>
                    </ul>
                    @if ($spmb_siswa->status == 'lulus')
                        <p class="mt-3 text-justify">DINYATAKAN <b class="text-bold">DITERIMA</b> sebagai peserta didik di {{$sekolah->nama}}.</p>
                        <p class="text-justify">Berikut adalah Informasi Pembayaran Sistem Penerimaan Siswa Baru :</p>
                        <p class="mt-3"><b>I. Pembayaran Pendaftaran</b></p>
                        <ul class="mt-2 list-disc list-inside">
                            <li>Nama Bank : {{$spmb_siswa->bank}}</li>
                            <li>No Virtual Account : {{$spmb_siswa->VA}}</li>
                            <li>Biaya : {{$spmb_siswa->biaya}}</li>
                        </ul>
                        {!! $deskripsi !!}
                        <a href="{{ route('spmb.cetak.hasil', $spmb_siswa->uuid) }}" target="_blank" class="inline-block w-full sm:w-fit mt-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Cetak Kartu Pembayaran</a>
                    @else
                        <p class="mt-3 text-justify">DINYATAKAN <b class="text-bold">TIDAK DITERIMA</b> sebagai peserta didik di {{$sekolah->nama}}. Hubungi Pihak Sekolah untuk menindaklanjuti hasil SPMB.</p>
                    @endif
                </div>
            </div>
            @else
                <div class="col-span-1">
                    <div class="rounded-lg bg-white shadow-md p-5">
                        <h5 class="text-base"><b>Hasil SPMB</b></h5>
                        <p>Pengumuman Penerimaan Siswa Baru untuk Tahun Ajaran yang akan datang belum dibuka. Kami mengimbau orang tua/wali murid dan calon pendaftar untuk mengecek website ini secara berkala guna memperoleh informasi terbaru terkait</p>
                    </div>
                </div>
            @endif
        </div>
    @endif
    
@endsection
