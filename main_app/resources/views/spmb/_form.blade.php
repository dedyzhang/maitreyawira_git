{{--
    Isian formulir SPMB di panel admin (Tambah & Edit).
    Kolom sama dengan formulir pendaftaran publik (home/spmb/daftar).
    $formulir: kolom yang diaktifkan sekolah. $siswa_form: biodata siswa saat edit / null saat tambah.
--}}
@php
    $isi = fn ($kolom) => $siswa_form[$kolom] ?? null;
    $opsiPendidikan = array_combine(
        $pendidikan = ['Tidak Sekolah', 'Putus SD', 'SD', 'SMP', 'SMA/SMK', 'Strata 1 (S1)', 'Strata 2 (S2)', 'Strata 3 (S3)'],
        $pendidikan
    );
    $opsiPenghasilan = array_combine(
        $penghasilan = ['Kurang dari Rp. 500.000', 'Rp. 500.000 - Rp. 999.999', 'Rp. 1.000.000 - Rp. 1.999.999', 'Rp. 2.000.000 - Rp. 4.999.999', 'Rp. 5.000.000 - Rp. 20.000.000', 'Tidak Berpenghasilan'],
        $penghasilan
    );
@endphp
<div class="space-y-5">
<x-form.section title="I. Identitas Pribadi Siswa" icon="person">
    <x-form.field name="nama" :value="$isi('nama')" label="Nama Lengkap Siswa" required placeholder="Masukkan Nama Lengkap Siswa" span />
    <div class="form-group">
        <label for="lk" @class(['spmb-label', 'is-error' => $errors->has('jk')])>Jenis Kelamin Siswa <span class="text-mw-red">*</span></label>
        <div id="group-jk" class="grid grid-cols-2 gap-3 rounded-2xl transition duration-150 sm:max-w-sm">
            <label for="lk" class="choice-pill">
                <input id="lk" type="radio" value="l" name="jk" class="text-mw-blue" @if(old('jk', $isi('jk')) == 'l') checked @endif>
                <span>Laki-Laki</span>
            </label>
            <label for="pr" class="choice-pill">
                <input id="pr" type="radio" value="p" name="jk" class="text-mw-blue" @if(old('jk', $isi('jk')) == 'p') checked @endif>
                <span>Perempuan</span>
            </label>
        </div>
        @error('jk')
            <p class="spmb-error"><span class="font-semibold">Perhatian!</span> Kolom ini wajib diisi.</p>
        @enderror
    </div>
    @if(in_array('nisn',$formulir))
        <x-form.field name="nisn" :value="$isi('nisn')" label="Nomor Induk Siswa Nasional (NISN)" required placeholder="Masukkan NISN Siswa" />
    @endif
    <x-form.field name="tempat_lahir" :value="$isi('tempat_lahir')" label="Tempat Lahir Siswa" required placeholder="Masukkan Tempat Lahir Siswa" />
    <x-form.field name="tanggal_lahir" :value="$isi('tanggal_lahir')" type="date" label="Tanggal Lahir Siswa" required placeholder="Masukkan Tanggal Lahir Siswa" />
    <x-form.select name="agama" :value="$isi('agama')" label="Agama Siswa" required :options="[
        'Buddha' => 'Buddha',
        'Islam' => 'Islam',
        'Protestan' => 'Kristen Protestan',
        'Katolik' => 'Kristen Katolik',
        'Hindu' => 'Hindu',
        'Konghucu' => 'Konghucu',
    ]" />
    @if(in_array('no_handphone',$formulir))
        <x-form.field name="no_handphone" :value="$isi('no_handphone')" label="No Handphone Siswa" required mask placeholder="Masukkan No Handphone Siswa" />
    @endif
    @if(in_array('no_whatsapp',$formulir))
        <x-form.field name="no_whatsapp" :value="$isi('no_whatsapp')" label="No Whatsapp Siswa" required mask placeholder="Masukkan No Whatsapp Siswa" />
    @endif
    @if(in_array('no_telepon',$formulir))
        <x-form.field name="no_telepon" :value="$isi('no_telepon')" label="No Telepon Rumah" mask placeholder="Masukkan No Telepon Rumah Siswa" />
    @endif
    @if(in_array('email',$formulir))
        <x-form.field name="email" :value="$isi('email')" label="Email Siswa" required placeholder="Masukkan Email Siswa" />
    @endif
    @if(in_array('tinggi_badan',$formulir))
        <x-form.field name="tinggi_badan" :value="$isi('tinggi_badan')" type="number" label="Tinggi Badan Siswa (cm)" required placeholder="Masukkan Dalam Bentuk Angka Saja" />
    @endif
    @if(in_array('berat_badan',$formulir))
        <x-form.field name="berat_badan" :value="$isi('berat_badan')" type="number" label="Berat Badan Siswa (kg)" required placeholder="Masukkan Dalam Bentuk Angka Saja" />
    @endif
    @if(in_array('whatsapp_ortu',$formulir))
        <x-form.field name="whatsapp_ortu" :value="$isi('whatsapp_ortu')" label="Whatsapp Orang Tua" required mask placeholder="Masukkan Dalam Bentuk Angka Saja" />
    @endif
</x-form.section>

{{-- II. Identitas Tempat Tinggal --}}
<x-form.section title="II. Identitas Tempat Tinggal" icon="home">
    <x-form.field name="alamat" :value="$isi('alamat')" type="textarea" label="Alamat Siswa" required placeholder="Masukkan Alamat Siswa" span />
    @if(in_array('rt_rw',$formulir))
        <x-form.field name="rt_rw" :value="$isi('rt_rw')" label="RT / RW" required placeholder="Masukkan RT / RW Alamat Siswa" />
    @endif
    @if(in_array('kelurahan',$formulir))
        <x-form.field name="kelurahan" :value="$isi('kelurahan')" label="Kelurahan" required placeholder="Masukkan Kelurahan Alamat Siswa" />
    @endif
    @if(in_array('kecamatan',$formulir))
        <x-form.field name="kecamatan" :value="$isi('kecamatan')" label="Kecamatan" required placeholder="Masukkan Kecamatan Alamat Siswa" />
    @endif
    @if(in_array('kabupaten',$formulir))
        <x-form.field name="kabupaten" :value="$isi('kabupaten')" label="Kabupaten/Kota" required placeholder="Masukkan Kabupaten/Kota Alamat Siswa" />
    @endif
    @if(in_array('provinsi',$formulir))
        <x-form.field name="provinsi" :value="$isi('provinsi')" label="Provinsi" required placeholder="Masukkan Provinsi Alamat Siswa" />
    @endif
    @if(in_array('tinggal_dengan',$formulir))
        <x-form.field name="tinggal_dengan" :value="$isi('tinggal_dengan')" label="Siswa Tinggal dengan" required placeholder="Masukkan Siswa tinggal dengan siapa" />
    @endif
    @if(in_array('jarak',$formulir))
        <x-form.field name="jarak" :value="$isi('jarak')" label="Jarak Rumah ke Sekolah ( km )" required placeholder="Masukkan dalam bentuk angka saja" />
    @endif
    @if(in_array('transportasi',$formulir))
        <x-form.field name="transportasi" :value="$isi('transportasi')" label="Alat Transportasi ke sekolah" required placeholder="Menggunakan Apa siswa ke sekolah ?" />
    @endif
</x-form.section>

{{-- Data Kependudukan --}}
@if(count(array_intersect($formulir, ['regis_akte','nik','anak_ke'])) > 0)
    <x-form.section title="Identitas Data Kependudukan" icon="badge">
        @if(in_array('regis_akte',$formulir))
            <x-form.field name="regis_akte" :value="$isi('regis_akte')" label="No Registrasi Akta Kelahiran Siswa" required placeholder="Masukkan No Registrasi Akta Kelahiran Siswa" />
        @endif
        @if(in_array('nik',$formulir))
            <x-form.field name="nik" :value="$isi('nik')" label="No Induk Kependudukan Siswa" required placeholder="Masukkan Nomor Induk Kependudukan Siswa" />
        @endif
        @if(in_array('anak_ke',$formulir))
            <div class="form-group md:col-span-2">
                <div class="grid grid-cols-2 gap-4 sm:max-w-md">
                    <div>
                        <label for="anak_ke" @class(['spmb-label', 'is-error' => $errors->has('anak_ke')])>Anak Ke <span class="text-mw-red">*</span></label>
                        <input type="number" name="anak_ke" id="anak_ke" @class(['spmb-input', 'is-error' => $errors->has('anak_ke')]) placeholder="Anak Ke" value="{{ old('anak_ke', $isi('anak_ke')) }}"/>
                    </div>
                    <div>
                        <label for="dari_ke" @class(['spmb-label', 'is-error' => $errors->has('dari_ke')])>Dari <span class="text-mw-red">*</span></label>
                        <input type="number" name="dari_ke" id="dari_ke" @class(['spmb-input', 'is-error' => $errors->has('dari_ke')]) placeholder="Dari" value="{{ old('dari_ke', $isi('dari_ke')) }}" />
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
            <x-form.field name="nama_ayah" :value="$isi('nama_ayah')" label="Nama Ayah" placeholder="Masukkan Nama Ayah" />
        @endif
        @if(in_array('nik_ayah',$formulir))
            <x-form.field name="nik_ayah" :value="$isi('nik_ayah')" label="NIK Ayah" placeholder="Masukkan NIK Ayah" />
        @endif
        @if(in_array('ttl_ayah',$formulir))
            <x-form.field name="tempat_lahir_ayah" :value="$isi('tempat_lahir_ayah')" label="Tempat Lahir Ayah" placeholder="Masukkan Tempat Lahir Ayah" />
            <x-form.field name="tanggal_lahir_ayah" :value="$isi('tanggal_lahir_ayah')" type="date" label="Tanggal Lahir Ayah" placeholder="Masukkan Tanggal Lahir Ayah" />
        @endif
        @if(in_array('pekerjaan_ayah',$formulir))
            <x-form.field name="pekerjaan_ayah" :value="$isi('pekerjaan_ayah')" label="Pekerjaan Ayah" placeholder="Masukkan Pekerjaan Ayah" />
        @endif
        @if(in_array('pendidikan_ayah',$formulir))
            <x-form.select name="pendidikan_ayah" :value="$isi('pendidikan_ayah')" label="Pendidikan Ayah" :options="$opsiPendidikan" />
        @endif
        @if(in_array('handphone_ayah',$formulir))
            <x-form.field name="handphone_ayah" :value="$isi('handphone_ayah')" label="No Handphone Ayah" mask placeholder="Masukkan Nomor Handphone Ayah" />
        @endif
        @if(in_array('penghasilan_ayah',$formulir))
            <x-form.select name="penghasilan_ayah" :value="$isi('penghasilan_ayah')" label="Penghasilan Ayah" :options="$opsiPenghasilan" />
        @endif
    </x-form.section>
@endif

{{-- Ibu --}}
@if(count(array_intersect($formulir, ['nama_ibu','nik_ibu','ttl_ibu','pekerjaan_ibu','pendidikan_ibu','handphone_ibu','penghasilan_ibu'])) > 0)
    <x-form.section title="Identitas Data Ibu" icon="woman">
        @if(in_array('nama_ibu',$formulir))
            <x-form.field name="nama_ibu" :value="$isi('nama_ibu')" label="Nama Ibu" placeholder="Masukkan Nama Ibu" />
        @endif
        @if(in_array('nik_ibu',$formulir))
            <x-form.field name="nik_ibu" :value="$isi('nik_ibu')" label="NIK Ibu" placeholder="Masukkan NIK Ibu" />
        @endif
        @if(in_array('ttl_ibu',$formulir))
            <x-form.field name="tempat_lahir_ibu" :value="$isi('tempat_lahir_ibu')" label="Tempat Lahir Ibu" placeholder="Masukkan Tempat Lahir Ibu" />
            <x-form.field name="tanggal_lahir_ibu" :value="$isi('tanggal_lahir_ibu')" type="date" label="Tanggal Lahir Ibu" placeholder="Masukkan Tanggal Lahir Ibu" />
        @endif
        @if(in_array('pekerjaan_ibu',$formulir))
            <x-form.field name="pekerjaan_ibu" :value="$isi('pekerjaan_ibu')" label="Pekerjaan Ibu" placeholder="Masukkan Pekerjaan Ibu" />
        @endif
        @if(in_array('pendidikan_ibu',$formulir))
            <x-form.select name="pendidikan_ibu" :value="$isi('pendidikan_ibu')" label="Pendidikan Ibu" :options="$opsiPendidikan" />
        @endif
        @if(in_array('handphone_ibu',$formulir))
            <x-form.field name="handphone_ibu" :value="$isi('handphone_ibu')" label="No Handphone Ibu" mask placeholder="Masukkan Nomor Handphone Ibu" />
        @endif
        @if(in_array('penghasilan_ibu',$formulir))
            <x-form.select name="penghasilan_ibu" :value="$isi('penghasilan_ibu')" label="Penghasilan Ibu" :options="$opsiPenghasilan" />
        @endif
    </x-form.section>
@endif

{{-- Wali --}}
@if(count(array_intersect($formulir, ['nama_wali','nik_wali','ttl_wali','pekerjaan_wali','pendidikan_wali','handphone_wali','penghasilan_wali'])) > 0)
    <x-form.section title="Identitas Data Wali" icon="family_restroom">
        @if(in_array('nama_wali',$formulir))
            <x-form.field name="nama_wali" :value="$isi('nama_wali')" label="Nama Wali" placeholder="Masukkan Nama Wali" />
        @endif
        @if(in_array('nik_wali',$formulir))
            <x-form.field name="nik_wali" :value="$isi('nik_wali')" label="NIK Wali" placeholder="Masukkan NIK Wali" />
        @endif
        @if(in_array('ttl_wali',$formulir))
            <x-form.field name="tempat_lahir_wali" :value="$isi('tempat_lahir_wali')" label="Tempat Lahir Wali" placeholder="Masukkan Tempat Lahir Wali" />
            <x-form.field name="tanggal_lahir_wali" :value="$isi('tanggal_lahir_wali')" type="date" label="Tanggal Lahir Wali" placeholder="Masukkan Tanggal Lahir Wali" />
        @endif
        @if(in_array('pekerjaan_wali',$formulir))
            <x-form.field name="pekerjaan_wali" :value="$isi('pekerjaan_wali')" label="Pekerjaan Wali" placeholder="Masukkan Pekerjaan Wali" />
        @endif
        @if(in_array('pendidikan_wali',$formulir))
            <x-form.select name="pendidikan_wali" :value="$isi('pendidikan_wali')" label="Pendidikan Wali" :options="$opsiPendidikan" />
        @endif
        @if(in_array('handphone_wali',$formulir))
            <x-form.field name="handphone_wali" :value="$isi('handphone_wali')" label="No Handphone Wali" mask placeholder="Masukkan Nomor Handphone Wali" />
        @endif
        @if(in_array('penghasilan_wali',$formulir))
            <x-form.select name="penghasilan_wali" :value="$isi('penghasilan_wali')" label="Penghasilan Wali" :options="$opsiPenghasilan" />
        @endif
    </x-form.section>
@endif

{{-- Penerima Kartu KPS/KIP --}}
@if(count(array_intersect($formulir, ['kps','kip'])) > 0)
    <x-form.section title="Penerima Kartu KPS / KIP" icon="credit_card">
        @if(in_array('kps',$formulir))
            <x-form.field name="kps" :value="$isi('kps')" label="No KPS ( Kartu Perlindungan Sosial )" placeholder="Masukkan No KPS Siswa" />
        @endif
        @if(in_array('kip',$formulir))
            <x-form.field name="kip" :value="$isi('kip')" label="No KIP ( Kartu Indonesia Pintar )" placeholder="Masukkan No KIP Siswa" />
        @endif
    </x-form.section>
@endif

{{-- Identitas Sekolah --}}
@if(count(array_intersect($formulir, ['jenis_pendaftaran','pindah_ke','sekolah_asal'])) > 0)
    <x-form.section title="Identitas Sekolah" icon="school">
        @if(in_array('jenis_pendaftaran',$formulir))
            <x-form.select name="jenis_pendaftaran" :value="$isi('jenis_pendaftaran')" label="Jenis Pendaftaran Siswa" required :options="[
                'Siswa Baru' => 'Siswa Baru',
                'Mutasi' => 'Siswa Mutasi/Pindahan',
            ]" />
        @endif
        @if(in_array('pindah_ke',$formulir))
            <x-form.field name="pindah_ke" :value="$isi('pindah_ke')" label="Pindah Ke Tingkat ( Khusus Pindahan Saja)" required placeholder="Pindah ke tingkat" />
        @endif
        @if(in_array('sekolah_asal',$formulir))
            <x-form.field name="sekolah_asal" :value="$isi('sekolah_asal')" label="Sekolah Asal" required placeholder="Masukkan Ke Sekolah Asal" span />
        @endif
    </x-form.section>
@endif
</div>
