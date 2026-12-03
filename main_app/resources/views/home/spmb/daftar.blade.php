@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/spmb.png')" img-class="background-horizontalscroll" :title="'SPMB '.$sekolah->kode" subtitle="Sistem Penerimaan Siswa Baru" />
    @php
        $opsiPendidikan = array_combine(
            $pendidikan = ['Tidak Sekolah', 'Putus SD', 'SD', 'SMP', 'SMA/SMK', 'Strata 1 (S1)', 'Strata 2 (S2)', 'Strata 3 (S3)'],
            $pendidikan
        );
        $opsiPenghasilan = array_combine(
            $penghasilan = ['Kurang dari Rp. 500.000', 'Rp. 500.000 - Rp. 999.999', 'Rp. 1.000.000 - Rp. 1.999.999', 'Rp. 2.000.000 - Rp. 4.999.999', 'Rp. 5.000.000 - Rp. 20.000.000', 'Tidak Berpenghasilan'],
            $penghasilan
        );
    @endphp
    @if($status['status'] == null || $status['status'] == 'tutup')
        <section class="bg-mw-mist px-4 py-14 sm:py-20 sm:px-6 lg:py-24">
            <div class="mx-auto flex max-w-2xl flex-col items-center rounded-3xl bg-white px-6 py-12 text-center ring-1 ring-mw-navy/8 sm:px-10" role="alert">
                <span class="grid size-16 place-items-center rounded-full bg-mw-gold-soft text-amber-700">
                    <span class="material-icons-round !text-[32px]" aria-hidden="true">event_busy</span>
                </span>
                <p class="mt-6 text-2xl font-extrabold tracking-tight text-mw-navy">Pendaftaran Ditutup</p>
                <p class="mt-3 text-base/7 text-mw-navy/70">Maaf, saat ini pendaftaran penerimaan siswa baru di {{$sekolah->nama}} sedang ditutup. Silakan kunjungi kembali di lain waktu.</p>
            </div>
        </section>
    @else
    <form id="form-pendaftaran-spmb" action="{{ route('home.spmb.store',$sekolah->uuid) }}" method="POST" class="bg-mw-mist">
        @csrf
        <div class="mx-auto max-w-5xl px-4 pt-12 pb-6 sm:pt-16 sm:px-6 lg:px-8 lg:pt-20">
            <div class="text-center">
                <h2 class="mw-h3">Formulir Penerimaan Siswa Baru</h2>
                <div class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-xs text-red-700 sm:text-sm">
                    <span class="font-bold text-red-600">*</span> Kolom bertanda bintang merah wajib diisi dengan benar dan lengkap.
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-5xl space-y-4 px-4 pb-6 sm:space-y-6 sm:px-6 lg:px-8">
            {{-- I. Identitas Pribadi Siswa --}}
            <x-form.section title="I. Identitas Pribadi Siswa" icon="person">
                <x-form.field name="nama" label="Nama Lengkap Siswa" required placeholder="Masukkan Nama Lengkap Siswa" span />
                <div class="form-group">
                    <label for="lk" @class(['spmb-label', 'is-error' => $errors->has('jk')])>Jenis Kelamin Siswa <span class="text-mw-red">*</span></label>
                    <div id="group-jk" class="grid grid-cols-2 gap-3 rounded-2xl transition duration-150 sm:max-w-sm">
                        <label for="lk" class="choice-pill">
                            <input id="lk" type="radio" value="l" name="jk" class="text-mw-blue" @if(@old('jk') == 'l') checked @endif>
                            <span>Laki-Laki</span>
                        </label>
                        <label for="pr" class="choice-pill">
                            <input id="pr" type="radio" value="p" name="jk" class="text-mw-blue" @if(@old('jk') == 'p') checked @endif>
                            <span>Perempuan</span>
                        </label>
                    </div>
                    @error('jk')
                        <p class="spmb-error"><span class="font-semibold">Perhatian!</span> Kolom ini wajib diisi.</p>
                    @enderror
                </div>
                @if(in_array('nisn',$formulir))
                    <x-form.field name="nisn" label="Nomor Induk Siswa Nasional (NISN)" required placeholder="Masukkan NISN Siswa" />
                @endif
                <x-form.field name="tempat_lahir" label="Tempat Lahir Siswa" required placeholder="Masukkan Tempat Lahir Siswa" />
                <x-form.field name="tanggal_lahir" type="date" label="Tanggal Lahir Siswa" required placeholder="Masukkan Tanggal Lahir Siswa" />
                <x-form.select name="agama" label="Agama Siswa" required :options="[
                    'Buddha' => 'Buddha',
                    'Islam' => 'Islam',
                    'Protestan' => 'Kristen Protestan',
                    'Katolik' => 'Kristen Katolik',
                    'Hindu' => 'Hindu',
                    'Konghucu' => 'Konghucu',
                ]" />
                @if(in_array('no_handphone',$formulir))
                    <x-form.field name="no_handphone" label="No Handphone Siswa" required mask placeholder="Masukkan No Handphone Siswa" />
                @endif
                @if(in_array('no_whatsapp',$formulir))
                    <x-form.field name="no_whatsapp" label="No Whatsapp Siswa" required mask placeholder="Masukkan No Whatsapp Siswa" />
                @endif
                @if(in_array('no_telepon',$formulir))
                    <x-form.field name="no_telepon" label="No Telepon Rumah" mask placeholder="Masukkan No Telepon Rumah Siswa" />
                @endif
                @if(in_array('email',$formulir))
                    <x-form.field name="email" label="Email Siswa" required placeholder="Masukkan Email Siswa" />
                @endif
                @if(in_array('tinggi_badan',$formulir))
                    <x-form.field name="tinggi_badan" type="number" label="Tinggi Badan Siswa (cm)" required placeholder="Masukkan Dalam Bentuk Angka Saja" />
                @endif
                @if(in_array('berat_badan',$formulir))
                    <x-form.field name="berat_badan" type="number" label="Berat Badan Siswa (kg)" required placeholder="Masukkan Dalam Bentuk Angka Saja" />
                @endif
                @if(in_array('whatsapp_ortu',$formulir))
                    <x-form.field name="whatsapp_ortu" label="Whatsapp Orang Tua" required mask placeholder="Masukkan Dalam Bentuk Angka Saja" />
                @endif
            </x-form.section>

            {{-- II. Identitas Tempat Tinggal --}}
            <x-form.section title="II. Identitas Tempat Tinggal" icon="home">
                <x-form.field name="alamat" type="textarea" label="Alamat Siswa" required placeholder="Masukkan Alamat Siswa" span />
                @if(in_array('rt_rw',$formulir))
                    <x-form.field name="rt_rw" label="RT / RW" required placeholder="Masukkan RT / RW Alamat Siswa" />
                @endif
                @if(in_array('kelurahan',$formulir))
                    <x-form.field name="kelurahan" label="Kelurahan" required placeholder="Masukkan Kelurahan Alamat Siswa" />
                @endif
                @if(in_array('kecamatan',$formulir))
                    <x-form.field name="kecamatan" label="Kecamatan" required placeholder="Masukkan Kecamatan Alamat Siswa" />
                @endif
                @if(in_array('kabupaten',$formulir))
                    <x-form.field name="kabupaten" label="Kabupaten/Kota" required placeholder="Masukkan Kabupaten/Kota Alamat Siswa" />
                @endif
                @if(in_array('provinsi',$formulir))
                    <x-form.field name="provinsi" label="Provinsi" required placeholder="Masukkan Provinsi Alamat Siswa" />
                @endif
                @if(in_array('tinggal_dengan',$formulir))
                    <x-form.field name="tinggal_dengan" label="Siswa Tinggal dengan" required placeholder="Masukkan Siswa tinggal dengan siapa" />
                @endif
                @if(in_array('jarak',$formulir))
                    <x-form.field name="jarak" label="Jarak Rumah ke Sekolah ( km )" required placeholder="Masukkan dalam bentuk angka saja" />
                @endif
                @if(in_array('transportasi',$formulir))
                    <x-form.field name="transportasi" label="Alat Transportasi ke sekolah" required placeholder="Menggunakan Apa siswa ke sekolah ?" />
                @endif
            </x-form.section>

            {{-- Data Kependudukan --}}
            @if(count(array_intersect($formulir, ['regis_akte','nik','anak_ke'])) > 0)
                <x-form.section title="Identitas Data Kependudukan" icon="badge">
                    @if(in_array('regis_akte',$formulir))
                        <x-form.field name="regis_akte" label="No Registrasi Akta Kelahiran Siswa" required placeholder="Masukkan No Registrasi Akta Kelahiran Siswa" />
                    @endif
                    @if(in_array('nik',$formulir))
                        <x-form.field name="nik" label="No Induk Kependudukan Siswa" required placeholder="Masukkan Nomor Induk Kependudukan Siswa" />
                    @endif
                    @if(in_array('anak_ke',$formulir))
                        <div class="form-group md:col-span-2">
                            <div class="grid grid-cols-2 gap-4 sm:max-w-md">
                                <div>
                                    <label for="anak_ke" @class(['spmb-label', 'is-error' => $errors->has('anak_ke')])>Anak Ke <span class="text-mw-red">*</span></label>
                                    <input type="number" name="anak_ke" id="anak_ke" @class(['spmb-input', 'is-error' => $errors->has('anak_ke')]) placeholder="Anak Ke" value="{{ old('anak_ke') }}"/>
                                </div>
                                <div>
                                    <label for="dari_ke" @class(['spmb-label', 'is-error' => $errors->has('dari_ke')])>Dari <span class="text-mw-red">*</span></label>
                                    <input type="number" name="dari_ke" id="dari_ke" @class(['spmb-input', 'is-error' => $errors->has('dari_ke')]) placeholder="Dari" value="{{ old('dari_ke') }}" />
                                </div>
                            </div>
                            @error('anak_ke')
                                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> Kolom Anak Ke wajib diisi.</p>
                            @enderror
                            @error('dari_ke')
                                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> Kolom Dari Ke wajib diisi.</p>
                            @enderror
                        </div>
                    @endif
                </x-form.section>
            @endif

            {{-- Ayah --}}
            @if(count(array_intersect($formulir, ['nama_ayah','nik_ayah','ttl_ayah','pekerjaan_ayah','pendidikan_ayah','handphone_ayah','penghasilan_ayah'])) > 0)
                <x-form.section title="Identitas Data Ayah" icon="man">
                    @if(in_array('nama_ayah',$formulir))
                        <x-form.field name="nama_ayah" label="Nama Ayah" placeholder="Masukkan Nama Ayah" />
                    @endif
                    @if(in_array('nik_ayah',$formulir))
                        <x-form.field name="nik_ayah" label="NIK Ayah" placeholder="Masukkan NIK Ayah" />
                    @endif
                    @if(in_array('ttl_ayah',$formulir))
                        <x-form.field name="tempat_lahir_ayah" label="Tempat Lahir Ayah" placeholder="Masukkan Tempat Lahir Ayah" />
                        <x-form.field name="tanggal_lahir_ayah" type="date" label="Tanggal Lahir Ayah" placeholder="Masukkan Tanggal Lahir Ayah" />
                    @endif
                    @if(in_array('pekerjaan_ayah',$formulir))
                        <x-form.field name="pekerjaan_ayah" label="Pekerjaan Ayah" placeholder="Masukkan Pekerjaan Ayah" />
                    @endif
                    @if(in_array('pendidikan_ayah',$formulir))
                        <x-form.select name="pendidikan_ayah" label="Pendidikan Ayah" :options="$opsiPendidikan" />
                    @endif
                    @if(in_array('handphone_ayah',$formulir))
                        <x-form.field name="handphone_ayah" label="No Handphone Ayah" mask placeholder="Masukkan Nomor Handphone Ayah" />
                    @endif
                    @if(in_array('penghasilan_ayah',$formulir))
                        <x-form.select name="penghasilan_ayah" label="Penghasilan Ayah" :options="$opsiPenghasilan" />
                    @endif
                </x-form.section>
            @endif

            {{-- Ibu --}}
            @if(count(array_intersect($formulir, ['nama_ibu','nik_ibu','ttl_ibu','pekerjaan_ibu','pendidikan_ibu','handphone_ibu','penghasilan_ibu'])) > 0)
                <x-form.section title="Identitas Data Ibu" icon="woman">
                    @if(in_array('nama_ibu',$formulir))
                        <x-form.field name="nama_ibu" label="Nama Ibu" placeholder="Masukkan Nama Ibu" />
                    @endif
                    @if(in_array('nik_ibu',$formulir))
                        <x-form.field name="nik_ibu" label="NIK Ibu" placeholder="Masukkan NIK Ibu" />
                    @endif
                    @if(in_array('ttl_ibu',$formulir))
                        <x-form.field name="tempat_lahir_ibu" label="Tempat Lahir Ibu" placeholder="Masukkan Tempat Lahir Ibu" />
                        <x-form.field name="tanggal_lahir_ibu" type="date" label="Tanggal Lahir Ibu" placeholder="Masukkan Tanggal Lahir Ibu" />
                    @endif
                    @if(in_array('pekerjaan_ibu',$formulir))
                        <x-form.field name="pekerjaan_ibu" label="Pekerjaan Ibu" placeholder="Masukkan Pekerjaan Ibu" />
                    @endif
                    @if(in_array('pendidikan_ibu',$formulir))
                        <x-form.select name="pendidikan_ibu" label="Pendidikan Ibu" :options="$opsiPendidikan" />
                    @endif
                    @if(in_array('handphone_ibu',$formulir))
                        <x-form.field name="handphone_ibu" label="No Handphone Ibu" mask placeholder="Masukkan Nomor Handphone Ibu" />
                    @endif
                    @if(in_array('penghasilan_ibu',$formulir))
                        <x-form.select name="penghasilan_ibu" label="Penghasilan Ibu" :options="$opsiPenghasilan" />
                    @endif
                </x-form.section>
            @endif

            {{-- Wali --}}
            @if(count(array_intersect($formulir, ['nama_wali','nik_wali','ttl_wali','pekerjaan_wali','pendidikan_wali','handphone_wali','penghasilan_wali'])) > 0)
                <x-form.section title="Identitas Data Wali" icon="family_restroom">
                    @if(in_array('nama_wali',$formulir))
                        <x-form.field name="nama_wali" label="Nama Wali" placeholder="Masukkan Nama Wali" />
                    @endif
                    @if(in_array('nik_wali',$formulir))
                        <x-form.field name="nik_wali" label="NIK Wali" placeholder="Masukkan NIK Wali" />
                    @endif
                    @if(in_array('ttl_wali',$formulir))
                        <x-form.field name="tempat_lahir_wali" label="Tempat Lahir Wali" placeholder="Masukkan Tempat Lahir Wali" />
                        <x-form.field name="tanggal_lahir_wali" type="date" label="Tanggal Lahir Wali" placeholder="Masukkan Tanggal Lahir Wali" />
                    @endif
                    @if(in_array('pekerjaan_wali',$formulir))
                        <x-form.field name="pekerjaan_wali" label="Pekerjaan Wali" placeholder="Masukkan Pekerjaan Wali" />
                    @endif
                    @if(in_array('pendidikan_wali',$formulir))
                        <x-form.select name="pendidikan_wali" label="Pendidikan Wali" :options="$opsiPendidikan" />
                    @endif
                    @if(in_array('handphone_wali',$formulir))
                        <x-form.field name="handphone_wali" label="No Handphone Wali" mask placeholder="Masukkan Nomor Handphone Wali" />
                    @endif
                    @if(in_array('penghasilan_wali',$formulir))
                        <x-form.select name="penghasilan_wali" label="Penghasilan Wali" :options="$opsiPenghasilan" />
                    @endif
                </x-form.section>
            @endif

            {{-- Penerima Kartu KPS/KIP --}}
            @if(count(array_intersect($formulir, ['kps','kip'])) > 0)
                <x-form.section title="Penerima Kartu KPS / KIP" icon="credit_card">
                    @if(in_array('kps',$formulir))
                        <x-form.field name="kps" label="No KPS ( Kartu Perlindungan Sosial )" placeholder="Masukkan No KPS Siswa" />
                    @endif
                    @if(in_array('kip',$formulir))
                        <x-form.field name="kip" label="No KIP ( Kartu Indonesia Pintar )" placeholder="Masukkan No KIP Siswa" />
                    @endif
                </x-form.section>
            @endif

            {{-- Identitas Sekolah --}}
            @if(count(array_intersect($formulir, ['jenis_pendaftaran','pindah_ke','sekolah_asal'])) > 0)
                <x-form.section title="Identitas Sekolah" icon="school">
                    @if(in_array('jenis_pendaftaran',$formulir))
                        <x-form.select name="jenis_pendaftaran" label="Jenis Pendaftaran Siswa" required :options="[
                            'Siswa Baru' => 'Siswa Baru',
                            'Mutasi' => 'Siswa Mutasi/Pindahan',
                        ]" />
                    @endif
                    @if(in_array('pindah_ke',$formulir))
                        <x-form.field name="pindah_ke" label="Pindah Ke Tingkat ( Khusus Pindahan Saja)" required placeholder="Pindah ke tingkat" />
                    @endif
                    @if(in_array('sekolah_asal',$formulir))
                        <x-form.field name="sekolah_asal" label="Sekolah Asal" required placeholder="Masukkan Ke Sekolah Asal" span />
                    @endif
                </x-form.section>
            @endif

            {{-- Persetujuan --}}
            <section class="spmb-section">
                <header class="mb-5 flex items-center gap-3 border-b border-mw-navy/8 pb-4 sm:mb-6 sm:pb-5">
                    <span class="grid size-10 shrink-0 sm:size-11 place-items-center rounded-2xl bg-mw-sky text-mw-blue">
                        <span class="material-icons-round" aria-hidden="true">task_alt</span>
                    </span>
                    <h3 class="text-base font-extrabold tracking-tight text-mw-navy sm:text-lg">Persetujuan</h3>
                </header>
                <div class="space-y-3">
                    <label for="konfirmasi1" class="konfirmasi-box consent-card">
                        <input id="konfirmasi1" type="checkbox" value="konfirmasi1" name="konfirmasi1" class="mt-0.5 size-5 shrink-0 rounded-md text-mw-blue @error('konfirmasi1') border-red-500 bg-red-100 @enderror" @if(old('konfirmasi1')) checked @endif>
                        <span>
                            <span class="block text-sm/6 font-medium text-mw-navy sm:text-[15px]/6">Dengan ini saya menyatakan saya sudah membaca ketentuan SPMB dan sudah memahami prosedural SPMB online yang diselenggarakan. <span class="font-bold text-mw-red">*</span></span>
                            @error('konfirmasi1')
                                <span class="spmb-error block"><span class="font-semibold">Perhatian!</span> Anda harus menyetujui ketentuan ini untuk melanjutkan.</span>
                            @enderror
                        </span>
                    </label>
                    <label for="konfirmasi2" class="konfirmasi-box consent-card">
                        <input id="konfirmasi2" type="checkbox" value="konfirmasi2" name="konfirmasi2" class="mt-0.5 size-5 shrink-0 rounded-md text-mw-blue @error('konfirmasi2') border-red-500 bg-red-100 @enderror" @if(old('konfirmasi2')) checked @endif>
                        <span>
                            <span class="block text-sm/6 font-medium text-mw-navy sm:text-[15px]/6">Dengan ini telah mengisi formulir penerimaan siswa baru dengan benar dan lengkap dan sesuai dengan data sebenarnya. <span class="font-bold text-mw-red">*</span></span>
                            @error('konfirmasi2')
                                <span class="spmb-error block"><span class="font-semibold">Perhatian!</span> Anda harus menyetujui ketentuan ini untuk melanjutkan.</span>
                            @enderror
                        </span>
                    </label>
                </div>
            </section>
        </div>

        @if($status_pernyataan == 'aktif')
            <div class="mx-auto max-w-5xl px-4 pt-4 pb-14 sm:pb-20 sm:px-6 lg:px-8 lg:pb-24">
                <div class="spmb-section flex flex-col items-start gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="max-w-md text-sm/6 text-mw-navy/70"><span class="font-bold text-mw-navy">Langkah Terakhir:</span> Sebelum pendaftaran berhasil dan akun (NIS & Password) diterbitkan, Anda wajib membaca dan menyetujui Surat Pernyataan.</p>
                    <button type="button" id="btn-lanjut-pernyataan" class="spmb-btn-primary w-full shrink-0 sm:w-auto">
                        <span class="material-icons-round text-xl">assignment</span>
                        <span>Lanjut ke Surat Pernyataan</span>
                        <svg class="ml-1 hidden h-5 w-5 sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </div>

            {{-- Raw Template Template Container --}}
            <div id="raw-surat-pernyataan" class="hidden">{!! $surat_pernyataan !!}</div>

            {{-- Modal Surat Pernyataan SPMB --}}
            <div id="modal-pernyataan" class="fixed inset-0 z-50 overflow-y-auto bg-mw-navy/60 backdrop-blur-xs hidden items-center justify-center p-3 sm:p-5" style="display: none;">
                <div class="my-auto flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl" onclick="event.stopPropagation();">
                    {{-- Modal Header --}}
                    <div class="flex items-center justify-between gap-4 border-b border-mw-navy/8 px-5 py-4 sm:px-6 sm:py-5">
                        <div>
                            <h3 class="text-lg font-extrabold tracking-tight text-mw-navy sm:text-xl">Surat Pernyataan Calon Peserta Didik Baru</h3>
                            <p class="mt-0.5 text-sm text-mw-navy/60">{{ $sekolah->nama }} &bull; Harap baca dan setujui pernyataan berikut</p>
                        </div>
                        <button type="button" id="btn-close-modal-x" class="inline-flex shrink-0 cursor-pointer items-center rounded-full p-2 text-mw-navy/50 hover:bg-mw-mist hover:text-mw-navy" aria-label="Tutup">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>

                    {{-- Modal Body (Scrollable Statement Document) --}}
                    <div class="flex-1 space-y-4 overflow-y-auto bg-white p-4 sm:p-6">
                        <div class="mb-1 flex items-center gap-2 text-sm text-mw-navy/60">
                            <span class="material-icons-round !text-[18px] text-mw-blue">info</span>
                            <span>Periksa kembali surat pernyataan berikut. Data pendaftar telah terisi secara otomatis sesuai input Anda.</span>
                        </div>

                        <div id="preview-surat-container" class="rounded-2xl border border-mw-navy/10 bg-mw-mist p-5 font-serif text-sm leading-relaxed text-gray-800 sm:p-6">
                            {{-- JavaScript will render the parsed statement with student details here --}}
                        </div>

                        {{-- Form Agreement & Signatory Inputs --}}
                        <div class="space-y-4 rounded-2xl bg-mw-sky p-4 font-sans sm:p-5">
                            <div>
                                <label for="nama_penyetuju" class="spmb-label">
                                    Nama Lengkap Penyetuju / Pencentang <span class="text-mw-red">*</span>
                                </label>
                                <input type="text" name="nama_penyetuju" id="nama_penyetuju" value="{{ old('nama_penyetuju') }}" placeholder="Contoh: Budi Santoso (Orang Tua / Wali / Calon Siswa)" class="spmb-input">
                                @error('nama_penyetuju')
                                    <p class="spmb-error">{{ $message }}</p>
                                @enderror
                                <p class="mt-1.5 text-[13px] text-mw-navy/60">Ketikkan nama lengkap Anda sebagai pihak yang menyatakan dan bertanggung jawab atas persetujuan ini.</p>
                            </div>

                            <div class="border-t border-mw-blue/15 pt-4">
                                <label class="flex cursor-pointer select-none items-start gap-3 rounded-xl">
                                    <input type="checkbox" name="setuju_pernyataan" id="setuju_pernyataan" value="1" @if(old('setuju_pernyataan')) checked @endif class="mt-0.5 size-5 shrink-0 rounded-md text-mw-blue">
                                    <span class="text-sm font-semibold leading-snug text-mw-navy">
                                        Saya menyatakan telah membaca, memahami, dan MENYETUJUI seluruh isi surat pernyataan di atas secara sadar, jujur, dan tanpa paksaan dari pihak manapun.
                                    </span>
                                </label>
                                @error('setuju_pernyataan')
                                    <p class="spmb-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-mw-navy/8 bg-mw-mist px-4 py-4 sm:px-6">
                        <button type="button" id="btn-tutup-modal" class="cursor-pointer rounded-full border-[1.5px] border-mw-navy/20 bg-white px-5 py-2.5 text-sm font-semibold text-mw-navy transition hover:border-mw-navy/40">
                            &larr; Kembali ke Formulir
                        </button>
                        <button type="button" id="btn-submit-final" class="spmb-btn-primary !py-3 !text-sm">
                            <span>Setuju & Selesaikan Pendaftaran</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="mx-auto max-w-5xl px-4 pt-4 pb-14 sm:pb-20 sm:px-6 lg:px-8 lg:pb-24">
                <div class="spmb-section flex justify-end">
                    <button type="submit" id="btn-submit-langsung" class="spmb-btn-primary w-full sm:w-auto">
                        <span>Daftar & Kirim Formulir Ke Sekolah</span>
                        <svg class="ml-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </div>
        @endif
    </form>
    @endif

    {{-- Modal Sukses Pendaftaran & Kredensial Akun Login (Muncul Tanpa Refresh Halaman) --}}
    <div id="modal-sukses-kredensial" class="fixed inset-0 z-50 overflow-y-auto bg-black/75 backdrop-blur-xs hidden items-center justify-center p-3 sm:p-5" style="display: none;">
        <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full flex flex-col overflow-hidden my-auto animate-in fade-in zoom-in duration-200" onclick="event.stopPropagation();">
            {{-- Header --}}
            <div class="p-5 sm:px-6 bg-mw-navy text-white flex items-center gap-3.5">
                <div class="w-11 h-11 bg-mw-gold text-mw-navy rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-extrabold tracking-tight leading-tight">Pendaftaran Berhasil!</h3>
                    <p class="text-sm text-white/70 mt-0.5">Akun Login Calon Siswa {{ $sekolah->nama }}</p>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-5 sm:p-6 bg-white space-y-4">
                <div class="p-3 bg-green-50 border border-green-200 rounded-xl text-xs sm:text-sm text-green-900 flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-green-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <span>Selamat! Formulir pendaftaran calon peserta didik baru telah berhasil tersimpan di sistem sekolah.</span>
                    </div>
                </div>

                <div class="text-xs sm:text-sm text-gray-700 space-y-1 bg-slate-50 p-3 rounded-lg border border-slate-200">
                    <div>Nama Calon Siswa: <strong id="pop-nama-siswa" class="text-gray-900">-</strong></div>
                    <div id="pop-penyetuju-wrapper">Surat Pernyataan Disetujui Oleh: <strong id="pop-nama-penyetuju" class="text-gray-900">-</strong></div>
                </div>

                {{-- KOTAK KREDENSIAL --}}
                <div class="p-4 bg-mw-sky border border-mw-blue/20 rounded-2xl space-y-3.5">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1 flex items-center justify-between">
                            <span>Username (NIS)</span>
                            <span class="text-[11px] font-normal text-blue-700">ID Login Masuk</span>
                        </label>
                        <div class="flex items-center gap-2 bg-white border border-blue-300 rounded-lg p-2 shadow-xs">
                            <input type="text" id="pop-username" value="" readonly class="w-full bg-transparent font-mono font-bold text-base sm:text-lg text-blue-900 outline-none border-none p-0 focus:ring-0 select-all cursor-text tracking-wide" />
                            <button type="button" onclick="salinPopKredensial('pop-username', this)" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-semibold flex items-center gap-1 shadow-xs transition cursor-pointer shrink-0">
                                <span class="btn-pop-text">Salin</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Password Awal</label>
                            <span class="text-[11px] text-gray-500 italic">Format DDMMYYYY</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white border border-blue-300 rounded-lg p-2 shadow-xs">
                            <input type="text" id="pop-password" value="" readonly class="w-full bg-transparent font-mono font-bold text-base sm:text-lg text-gray-900 outline-none border-none p-0 focus:ring-0 select-all cursor-text tracking-wider" />
                            <button type="button" onclick="togglePopPasswordDisplay(this)" class="p-1 text-gray-400 hover:text-gray-700 rounded transition cursor-pointer" title="Sembunyikan / Tampilkan Password">
                                <svg id="pop-eye-visible" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <svg id="pop-eye-hidden" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                            </button>
                            <button type="button" onclick="salinPopKredensial('pop-password', this)" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-semibold flex items-center gap-1 shadow-xs transition cursor-pointer shrink-0">
                                <span class="btn-pop-text">Salin</span>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-blue-200">
                        <button type="button" id="btn-salin-pop-semua" onclick="salinPopSemuaDataAkun()" class="w-full py-2 px-3 bg-white hover:bg-blue-50 border border-blue-400 text-blue-700 rounded-lg text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            <span id="btn-salin-pop-text">Salin Semua Informasi Akun</span>
                        </button>
                    </div>
                </div>

                <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 p-2.5 rounded-lg leading-relaxed">
                    <strong>Penting:</strong> Simpan atau catat Username dan Password di atas. Akun ini digunakan untuk login ke portal siswa guna melengkapi berkas dan melihat hasil seleksi.
                </p>
            </div>

            {{-- Footer --}}
            <div class="p-4 sm:p-5 border-t border-mw-navy/8 bg-mw-mist flex flex-wrap items-center justify-end gap-3">
                <a href="#" id="pop-btn-cetak" target="_blank" class="px-5 py-2.5 bg-white border-[1.5px] border-mw-navy/20 hover:border-mw-navy/40 text-mw-navy font-semibold rounded-full text-sm flex items-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span>Cetak Surat Pernyataan</span>
                </a>
                <a href="#" id="pop-btn-login" class="px-5 py-2.5 bg-mw-blue hover:bg-mw-navy text-white font-bold rounded-full text-sm flex items-center gap-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>Masuk ke Halaman Login</span>
                </a>
            </div>
        </div>
    </div>

    <style>
        .input-wajib-kosong {
            border: 2px solid #ef4444 !important;
            background-color: #fef2f2 !important;
            color: #991b1b !important;
            box-shadow: 0 0 0 1px #ef4444 !important;
        }
        .input-wajib-kosong::placeholder {
            color: #f87171 !important;
        }
        .box-wajib-kosong {
            border: 2px solid #ef4444 !important;
            background-color: #fef2f2 !important;
            border-radius: 1rem;
        }
    </style>

    <script type="module">
        try {
            if ($.fn && $.fn.mask) {
                $('.mask-phone').mask('0000-0000-00000');
                $('#rt_rw').mask('000 / 000');
            }
        } catch (e) {
            console.warn('Mask error:', e);
        }

        // Fungsi menampilkan alert menggunakan jquery-confirm (oAlert / $.alert)
        function tampilkanAlert(tipe, judul, konten) {
            if (window.$ && window.$('.jconfirm:visible').length > 0) {
                return;
            }
            if (typeof window.oAlert === 'function') {
                window.oAlert(tipe, judul, konten);
            } else if (window.$ && typeof window.$.alert === 'function') {
                window.$.alert({
                    type: tipe,
                    title: judul,
                    content: konten,
                    icon: 'fa-solid fa-triangle-exclamation',
                    useBootstrap: false,
                });
            } else {
                alert(judul + '\n' + konten.replace(/<[^>]*>?/gm, ''));
            }
        }
        window.tampilkanAlert = tampilkanAlert;

        // Fungsi Validasi Seluruh Field Wajib di Formulir
        function validasiFormulirUtama() {
            let adaError = false;
            let $elemenErrorPertama = null;
            let daftarError = [];

            // Reset seluruh tanda error sebelumnya
            $('.input-wajib-kosong').removeClass('input-wajib-kosong border-red-500 bg-red-50 text-red-900');
            $('#group-jk').removeClass('box-wajib-kosong');
            $('.konfirmasi-box').removeClass('box-wajib-kosong');

            function tandaiError($el, namaKolom, isContainer = false) {
                adaError = true;
                daftarError.push(namaKolom);
                if (isContainer) {
                    $el.addClass('box-wajib-kosong');
                } else if ($el && $el.length) {
                    $el.addClass('input-wajib-kosong');
                }
                if (!$elemenErrorPertama && $el && $el.length) {
                    $elemenErrorPertama = $el;
                }
            }

            // 1. Nama Lengkap Siswa
            const $nama = $('#nama');
            if ($nama.length && !$.trim($nama.val())) {
                tandaiError($nama, 'Nama Lengkap Siswa');
            }

            // 2. Jenis Kelamin Siswa
            const jkVal = $('input[name="jk"]:checked').val();
            if (!jkVal) {
                const $groupJk = $('#group-jk');
                tandaiError($groupJk, 'Jenis Kelamin Siswa', true);
            }

            // 3. NISN
            const $nisn = $('#nisn');
            if ($nisn.length && !$.trim($nisn.val())) {
                tandaiError($nisn, 'Nomor Induk Siswa Nasional (NISN)');
            }

            // 4. Tempat Lahir
            const $tempatLahir = $('#tempat_lahir');
            if ($tempatLahir.length && !$.trim($tempatLahir.val())) {
                tandaiError($tempatLahir, 'Tempat Lahir Siswa');
            }

            // 5. Tanggal Lahir
            const $tglLahir = $('#tanggal_lahir');
            if ($tglLahir.length && !$.trim($tglLahir.val())) {
                tandaiError($tglLahir, 'Tanggal Lahir Siswa');
            }

            // 6. Agama
            const $agama = $('#agama');
            if ($agama.length && !$agama.val()) {
                tandaiError($agama, 'Agama Siswa');
            }

            // 7. No Handphone Siswa
            const $noHp = $('#no_handphone');
            if ($noHp.length && !$.trim($noHp.val())) {
                tandaiError($noHp, 'No Handphone Siswa');
            }

            // 8. No Whatsapp Siswa
            const $noWa = $('#no_whatsapp');
            if ($noWa.length && !$.trim($noWa.val())) {
                tandaiError($noWa, 'No Whatsapp Siswa');
            }

            // 9. Email Siswa
            const $email = $('#email');
            if ($email.length && !$.trim($email.val())) {
                tandaiError($email, 'Email Siswa');
            }

            // 10. Tinggi Badan
            const $tinggi = $('#tinggi_badan');
            if ($tinggi.length && !$.trim($tinggi.val())) {
                tandaiError($tinggi, 'Tinggi Badan Siswa');
            }

            // 11. Berat Badan
            const $berat = $('#berat_badan');
            if ($berat.length && !$.trim($berat.val())) {
                tandaiError($berat, 'Berat Badan Siswa');
            }

            // 12. Whatsapp Orang Tua
            const $waOrtu = $('#whatsapp_ortu');
            if ($waOrtu.length && !$.trim($waOrtu.val())) {
                tandaiError($waOrtu, 'Whatsapp Orang Tua');
            }

            // 13. Alamat Siswa
            const $alamat = $('#alamat');
            if ($alamat.length && !$.trim($alamat.val())) {
                tandaiError($alamat, 'Alamat Siswa');
            }

            // 14. RT / RW
            const $rtRw = $('#rt_rw');
            if ($rtRw.length && !$.trim($rtRw.val())) {
                tandaiError($rtRw, 'RT / RW Siswa');
            }

            // 15. Kelurahan
            const $kelurahan = $('#kelurahan');
            if ($kelurahan.length && !$.trim($kelurahan.val())) {
                tandaiError($kelurahan, 'Kelurahan');
            }

            // 16. Kecamatan
            const $kecamatan = $('#kecamatan');
            if ($kecamatan.length && !$.trim($kecamatan.val())) {
                tandaiError($kecamatan, 'Kecamatan');
            }

            // 17. Kabupaten/Kota
            const $kabupaten = $('#kabupaten');
            if ($kabupaten.length && !$.trim($kabupaten.val())) {
                tandaiError($kabupaten, 'Kabupaten/Kota');
            }

            // 18. Provinsi
            const $provinsi = $('#provinsi');
            if ($provinsi.length && !$.trim($provinsi.val())) {
                tandaiError($provinsi, 'Provinsi');
            }

            // 19. Siswa Tinggal Dengan
            const $tinggalDengan = $('#tinggal_dengan');
            if ($tinggalDengan.length && !$.trim($tinggalDengan.val())) {
                tandaiError($tinggalDengan, 'Siswa Tinggal Dengan');
            }

            // 20. Jarak Rumah ke Sekolah
            const $jarak = $('#jarak');
            if ($jarak.length && !$.trim($jarak.val())) {
                tandaiError($jarak, 'Jarak Rumah ke Sekolah');
            }

            // 21. Alat Transportasi
            const $transportasi = $('#transportasi');
            if ($transportasi.length && !$.trim($transportasi.val())) {
                tandaiError($transportasi, 'Alat Transportasi ke Sekolah');
            }

            // 22. No Registrasi Akta Kelahiran
            const $regisAkte = $('#regis_akte');
            if ($regisAkte.length && !$.trim($regisAkte.val())) {
                tandaiError($regisAkte, 'No Registrasi Akta Kelahiran');
            }

            // 23. NIK Siswa
            const $nik = $('#nik');
            if ($nik.length && !$.trim($nik.val())) {
                tandaiError($nik, 'No Induk Kependudukan (NIK) Siswa');
            }

            // 24. Anak Ke & Dari
            const $anakKe = $('#anak_ke');
            if ($anakKe.length && !$.trim($anakKe.val())) {
                tandaiError($anakKe, 'Anak Ke');
            }
            const $dariKe = $('#dari_ke');
            if ($dariKe.length && !$.trim($dariKe.val())) {
                tandaiError($dariKe, 'Dari (Jumlah Saudara)');
            }

            // 25. Jenis Pendaftaran
            const $jenisDaftar = $('#jenis_pendaftaran');
            if ($jenisDaftar.length && !$jenisDaftar.val()) {
                tandaiError($jenisDaftar, 'Jenis Pendaftaran Siswa');
            } else if ($jenisDaftar.val() === 'Mutasi') {
                const $pindahKe = $('#pindah_ke');
                if ($pindahKe.length && !$.trim($pindahKe.val())) {
                    tandaiError($pindahKe, 'Pindah Ke Tingkat');
                }
            }

            // 26. Sekolah Asal
            const $sekolahAsal = $('#sekolah_asal');
            if ($sekolahAsal.length && !$.trim($sekolahAsal.val())) {
                tandaiError($sekolahAsal, 'Sekolah Asal');
            }

            // 27. Persetujuan Ketentuan & Kebenaran Data (Checkboxes)
            const c1 = $('#konfirmasi1').is(':checked');
            const c2 = $('#konfirmasi2').is(':checked');
            if (!c1) {
                const $box1 = $('#konfirmasi1').closest('.konfirmasi-box');
                tandaiError($box1, 'Persetujuan Ketentuan SPMB', true);
            }
            if (!c2) {
                const $box2 = $('#konfirmasi2').closest('.konfirmasi-box');
                tandaiError($box2, 'Pernyataan Kebenaran Data Formulir', true);
            }

            if (adaError) {
                // Scroll ke kolom kosong pertama
                if ($elemenErrorPertama && $elemenErrorPertama.length) {
                    $('html, body').animate({
                        scrollTop: $elemenErrorPertama.offset().top - 140
                    }, 500);
                    $elemenErrorPertama.focus();
                }

                // Susun pesan untuk jquery-confirm
                let pesanHtml = '<div class="text-left text-sm text-gray-700 leading-relaxed">';
                pesanHtml += '<p class="mb-2 font-semibold text-red-600">Mohon lengkapi seluruh kolom yang bertanda wajib (<span class="text-red-700 font-bold">*</span>) berikut:</p>';
                pesanHtml += '<ul class="list-disc pl-5 text-xs text-gray-800 space-y-1 max-h-48 overflow-y-auto">';
                daftarError.forEach(function(item) {
                    pesanHtml += '<li><strong>' + item + '</strong> belum diisi / disetujui</li>';
                });
                pesanHtml += '</ul>';
                pesanHtml += '<p class="mt-2 text-xs text-gray-500 italic">Kolom yang belum lengkap telah ditandai dengan warna merah.</p>';
                pesanHtml += '</div>';

                tampilkanAlert('red', 'Kolom Wajib Belum Lengkap', pesanHtml);
                return false;
            }

            return true;
        }
        window.validasiFormulirUtama = validasiFormulirUtama;

        // Otomatis hilangkan warna merah saat pengguna mulai mengetik atau memilih input
        $(document).on('input change', '.input-wajib-kosong, input, select, textarea', function() {
            if ($.trim($(this).val())) {
                $(this).removeClass('input-wajib-kosong border-red-500 bg-red-50 text-red-900');
            }
        });
        $('input[name="jk"]').on('change', function() {
            $('#group-jk').removeClass('box-wajib-kosong');
        });
        $('#konfirmasi1').on('change', function() {
            if ($(this).is(':checked')) {
                $(this).closest('.konfirmasi-box').removeClass('box-wajib-kosong');
            }
        });
        $('#konfirmasi2').on('change', function() {
            if ($(this).is(':checked')) {
                $(this).closest('.konfirmasi-box').removeClass('box-wajib-kosong');
            }
        });

        function tampilkanModalSukses(data) {
            $('#pop-nama-siswa').text(data.nama || '-');
            if (data.nama_penyetuju) {
                $('#pop-penyetuju-wrapper').show();
                $('#pop-nama-penyetuju').text(data.nama_penyetuju);
            } else {
                $('#pop-penyetuju-wrapper').hide();
            }
            $('#pop-username').val(data.nis || '-');
            $('#pop-password').val(data.pass || '-');

            if (data.pernyataan_setuju && data.cetak_pernyataan_url) {
                $('#pop-btn-cetak').attr('href', data.cetak_pernyataan_url).removeClass('hidden').show();
            } else {
                $('#pop-btn-cetak').addClass('hidden').hide();
            }

            if (data.login_url) {
                $('#pop-btn-login').attr('href', data.login_url);
            } else {
                $('#pop-btn-login').attr('href', '/user/signin?username=' + encodeURIComponent(data.nis));
            }

            $('#modal-sukses-kredensial').removeClass('hidden').css('display', 'flex');
            $('body').addClass('overflow-hidden');
        }
        window.tampilkanModalSukses = tampilkanModalSukses;

        function kirimPendaftaranAjax(btnSubmit) {
            const $btn = $(btnSubmit);
            const originalHtml = $btn.html();
            $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed').html(`
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Memproses Pendaftaran...</span>
            `);

            const form = document.getElementById('form-pendaftaran-spmb');
            const formData = new FormData(form);

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response && response.success) {
                        if (typeof window.tutupModalPernyataan === 'function') {
                            window.tutupModalPernyataan();
                        }
                        tampilkanModalSukses(response);
                    } else {
                        $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(originalHtml);
                        tampilkanAlert('red', 'Terjadi Kesalahan', (response && response.message) ? response.message : 'Gagal menyimpan pendaftaran. Silakan coba lagi.');
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(originalHtml);
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        let errorList = '<ul class="list-disc pl-5 text-xs text-red-700 space-y-1">';
                        for (const key in xhr.responseJSON.errors) {
                            errorList += '<li>' + xhr.responseJSON.errors[key][0] + '</li>';
                        }
                        errorList += '</ul>';
                        tampilkanAlert('red', 'Kolom Belum Lengkap', errorList);
                    } else {
                        tampilkanAlert('red', 'Gagal Memproses', 'Terjadi gangguan saat memproses formulir (' + xhr.status + '). Silakan periksa koneksi dan coba lagi.');
                    }
                }
            });
        }
        window.kirimPendaftaranAjax = kirimPendaftaranAjax;

        function salinPopKredensial(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const originalType = input.type;
            if (input.type === 'password') input.type = 'text';
            input.select();
            input.setSelectionRange(0, 99999);
            try {
                navigator.clipboard.writeText(input.value).then(() => feedbackSalin(btn)).catch(() => {
                    document.execCommand('copy');
                    feedbackSalin(btn);
                });
            } catch(e) {
                document.execCommand('copy');
                feedbackSalin(btn);
            }
            input.type = originalType;
        }
        window.salinPopKredensial = salinPopKredensial;

        function feedbackSalin(btn) {
            if (!btn) return;
            const $text = $(btn).find('.btn-pop-text');
            const orig = $text.text();
            $text.text('Tersalin!');
            $(btn).removeClass('bg-blue-600 hover:bg-blue-700').addClass('bg-green-600 hover:bg-green-700');
            setTimeout(() => {
                $text.text(orig);
                $(btn).removeClass('bg-green-600 hover:bg-green-700').addClass('bg-blue-600 hover:bg-blue-700');
            }, 2000);
        }

        function togglePopPasswordDisplay(btn) {
            const input = document.getElementById('pop-password');
            const eyeVis = document.getElementById('pop-eye-visible');
            const eyeHid = document.getElementById('pop-eye-hidden');
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                eyeVis.classList.remove('hidden');
                eyeHid.classList.add('hidden');
            } else {
                input.type = 'password';
                eyeVis.classList.add('hidden');
                eyeHid.classList.remove('hidden');
            }
        }
        window.togglePopPasswordDisplay = togglePopPasswordDisplay;

        function salinPopSemuaDataAkun() {
            const username = $('#pop-username').val();
            const password = $('#pop-password').val();
            const nama = $('#pop-nama-siswa').text();
            const sekolah = "{{ $sekolah->nama }}";
            const loginUrl = window.location.origin + '/user/signin?username=' + encodeURIComponent(username);

            const teks = 
`AKUN PENDAFTARAN SPMB
Sekolah: ${sekolah}
Nama Calon Siswa: ${nama}
Username / NIS: ${username}
Password: ${password}
Link Login: ${loginUrl}

Simpan informasi ini dengan baik untuk login ke sistem SPMB.`;

            navigator.clipboard.writeText(teks).then(() => {
                const $span = $('#btn-salin-pop-text');
                const orig = $span.text();
                $span.text('Semua Info Berhasil Tersalin!');
                $('#btn-salin-pop-semua').removeClass('bg-white text-blue-700').addClass('bg-green-100 text-green-800 border-green-400');
                setTimeout(() => {
                    $span.text(orig);
                    $('#btn-salin-pop-semua').removeClass('bg-green-100 text-green-800 border-green-400').addClass('bg-white text-blue-700');
                }, 2500);
            }).catch(() => {
                alert('Gagal menyalin teks secara otomatis. Silakan salin manual.');
            });
        }
        window.salinPopSemuaDataAkun = salinPopSemuaDataAkun;

        // Submit langsung jika status pernyataan nonaktif
        $(document).off('click', '#btn-submit-langsung').on('click', '#btn-submit-langsung', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            if (!validasiFormulirUtama()) {
                return false;
            }
            kirimPendaftaranAjax(this);
        });

        @if($status_pernyataan == 'aktif')
            function formatTanggalIndo(dateStr) {
                if (!dateStr) return '-';
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    const bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    return parseInt(parts[2]) + ' ' + (bulan[parseInt(parts[1])] || parts[1]) + ' ' + parts[0];
                }
                return dateStr;
            }

            function updatePernyataanPreview() {
                let template = $('#raw-surat-pernyataan').html() || '';
                const nama = $('#nama').val() || '-';
                const tempatLahir = $('#tempat_lahir').val() || '-';
                const tglLahir = formatTanggalIndo($('#tanggal_lahir').val());
                const jkVal = $('input[name="jk"]:checked').val();
                const jk = jkVal === 'l' ? 'Laki-Laki' : (jkVal === 'p' ? 'Perempuan' : '-');
                const nisn = $('#nisn').val() || '-';
                const agama = $('#agama').val() || '-';
                const alamat = $('#alamat').val() || '-';
                const penyetuju = $('#nama_penyetuju').val() || nama;
                const sekolah = "{{ $sekolah->nama }}";
                const currentYear = new Date().getFullYear();
                const tahunAjaran = currentYear + '/' + (currentYear + 1);
                const now = new Date();
                const bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                const tglPernyataan = now.getDate() + ' ' + bulanIndo[now.getMonth()] + ' ' + now.getFullYear();

                template = template.replaceAll('[NAMA_SISWA]', nama);
                template = template.replaceAll('[TEMPAT_LAHIR]', tempatLahir);
                template = template.replaceAll('[TANGGAL_LAHIR]', tglLahir);
                template = template.replaceAll('[JENIS_KELAMIN]', jk);
                template = template.replaceAll('[NISN]', nisn);
                template = template.replaceAll('[AGAMA]', agama);
                template = template.replaceAll('[ALAMAT]', alamat);
                template = template.replaceAll('[SEKOLAH]', sekolah);
                template = template.replaceAll('[NAMA_SEKOLAH]', sekolah);
                template = template.replaceAll('[KODE_SEKOLAH]', "{{ $sekolah->kode }}");
                template = template.replaceAll('[TAHUN_AJARAN]', tahunAjaran);
                template = template.replaceAll('[TANGGAL_PERNYATAAN]', tglPernyataan);
                template = template.replaceAll('[NIS]', '-');
                template = template.replaceAll('[NAMA_PENYETUJU]', penyetuju);

                $('#preview-surat-container').html(template);
            }

            let isOpeningModal = false;
            function bukaModalPernyataan() {
                if (isOpeningModal) return;
                isOpeningModal = true;
                setTimeout(function() {
                    isOpeningModal = false;
                }, 500);

                // Validasi seluruh kolom wajib sebelum membuka modal
                if (!validasiFormulirUtama()) {
                    return;
                }

                if (!$.trim($('#nama_penyetuju').val())) {
                    const namaAyah = $.trim($('#nama_ayah').val());
                    const namaIbu = $.trim($('#nama_ibu').val());
                    const namaWali = $.trim($('#nama_wali').val());
                    const defaultPenyetuju = namaAyah || namaIbu || namaWali || $.trim($('#nama').val());
                    if (defaultPenyetuju) {
                        $('#nama_penyetuju').val(defaultPenyetuju);
                    }
                }

                updatePernyataanPreview();
                $('#modal-pernyataan').removeClass('hidden').css('display', 'flex');
                $('body').addClass('overflow-hidden');
            }

            function tutupModalPernyataan() {
                $('#modal-pernyataan').addClass('hidden').css('display', 'none');
                $('body').removeClass('overflow-hidden');
            }

            // Expose globally so onclick attributes work seamlessly
            window.bukaModalPernyataan = bukaModalPernyataan;
            window.tutupModalPernyataan = tutupModalPernyataan;

            $(document).off('click', '#btn-lanjut-pernyataan').on('click', '#btn-lanjut-pernyataan', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                bukaModalPernyataan();
            });

            $('#btn-close-modal-x, #btn-tutup-modal').on('click', function(e) {
                e.preventDefault();
                tutupModalPernyataan();
            });

            $('#modal-pernyataan').on('click', function(e) {
                if (e.target === this) {
                    tutupModalPernyataan();
                }
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('#modal-pernyataan').is(':visible')) {
                    tutupModalPernyataan();
                }
            });

            $('#nama_penyetuju').on('input', function() {
                $(this).removeClass('input-wajib-kosong');
                updatePernyataanPreview();
            });
            $('#setuju_pernyataan').on('change', function() {
                $(this).closest('label').removeClass('box-wajib-kosong p-2');
            });

            $('#btn-submit-final').on('click', function(e) {
                e.preventDefault();
                const penyetuju = $.trim($('#nama_penyetuju').val());
                const setuju = $('#setuju_pernyataan').is(':checked');

                if (!penyetuju) {
                    $('#nama_penyetuju').addClass('input-wajib-kosong');
                    tampilkanAlert('red', 'Nama Penyetuju Wajib Diisi', 'Silakan masukkan Nama Lengkap Penyetuju / Pencentang pada formulir persetujuan.');
                    $('#nama_penyetuju').focus();
                    return false;
                }

                if (!setuju) {
                    $('#setuju_pernyataan').closest('label').addClass('box-wajib-kosong p-2');
                    tampilkanAlert('red', 'Persetujuan Wajib Dicentang', 'Anda wajib membaca dan mencentang kotak pernyataan persetujuan di bawah ini sebelum menyelesaikan pendaftaran.');
                    $('#setuju_pernyataan').focus();
                    return false;
                }

                kirimPendaftaranAjax(this);
            });

            @if($errors->has('nama_penyetuju') || $errors->has('setuju_pernyataan') || old('setuju_pernyataan'))
                setTimeout(function() {
                    bukaModalPernyataan();
                }, 100);
            @endif
        @endif
    </script>
@endsection
