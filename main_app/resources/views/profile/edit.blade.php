@extends('layouts.main')

@section('container')
    @php
        $profil = $sekolah->profile;
        $urai = fn ($kolom) => ($profil && $profil->{$kolom} != null) ? unserialize($profil->{$kolom}) : [];
        $jumlah_siswa = $urai('jumlah_siswa');
        $jumlah_guru = $urai('jumlah_guru');
        $pendik_akhir_guru = $urai('pendik_akhir_guru');
        $prestasi_akademik = $urai('prestasi_akademik');
        $prestasi_non_akademik = $urai('prestasi_non_akademik');
        $opsiAkreditasi = ['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D'];
        $noImage = Vite::asset('resources/images/no_image.jpg');
    @endphp

    <div class="admin-card">
        <h1 class="admin-title">Edit Profil {{ $sekolah->nama }}</h1>
        <p class="admin-subtitle">Halaman untuk mengatur Profile Sekolah Naungan</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('profile.update', $sekolah->uuid) }}" enctype="multipart/form-data">
            @method('put')
            @csrf
            <div class="admin-form has-panel">
                <div class="admin-form-main">
                    <section class="admin-section">
                        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">badge</span>Identitas Sekolah</h2>
                        <div class="admin-fields cols-2">
                            <x-form.field name="nama" label="Nama Sekolah" placeholder="Masukkan Nama Sekolah" :value="$sekolah->nama" disabled span />
                            <x-form.field name="nss" type="number" label="NSS Sekolah" placeholder="Masukkan nss Sekolah" :value="$profil->nss ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="npsn" type="number" label="Nomor Pokok Sekolah Nasional (NPSN)" placeholder="Masukkan npsn Sekolah" :value="$profil->npsn ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="sk_izin_operasional" label="SK Izin Operasional" placeholder="Masukkan sk_izin_operasional Sekolah" :value="$profil->sk_izin_operasional ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="tanggal_izin_operasional" type="date" label="Tanggal Izin Operasional" :value="$profil->tanggal_izin_operasional ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="nama_kepsek" label="Nama Kepala Sekolah" placeholder="Masukkan Nama Kepala Sekolah" :value="$profil->nama_kepsek ?? ''" pesan="Wajib Diisi" span />
                        </div>
                    </section>

                    <section class="admin-section">
                        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">place</span>Alamat &amp; Kontak</h2>
                        <div class="admin-fields cols-2">
                            <x-form.field name="alamat" type="textarea" label="Alamat Sekolah" placeholder="Masukkan Alamat Sekolah" :value="$profil->alamat_jalan ?? $sekolah->alamat" pesan="Wajib Diisi" span />
                            <x-form.field name="kelurahan" label="Kelurahan" placeholder="Masukkan kelurahan Sekolah" :value="$profil->alamat_kelurahan ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="kecamatan" label="Kecamatan" placeholder="Masukkan kecamatan Sekolah" :value="$profil->alamat_kecamatan ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="kota" label="Kota" placeholder="Masukkan kota Sekolah" :value="$profil->alamat_kota ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="provinsi" label="Provinsi" placeholder="Masukkan provinsi Sekolah" :value="$profil->alamat_provinsi ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="kode_pos" label="Kode Pos" placeholder="Masukkan Kode Pos Sekolah" :value="$profil->alamat_kode_pos ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="contact" label="Kontak Sekolah" placeholder="Masukkan Kontak Sekolah" :value="$sekolah->contact" pesan="Wajib Diisi" />
                            <x-form.field name="email" label="Email Sekolah" placeholder="Masukkan Email Sekolah" :value="$sekolah->email" pesan="Wajib Diisi dan Harus Berformat Email" span />
                            <x-form.field name="maps" label="IFrame Peta Lokasi Sekolah" placeholder="Masukkan IFrame Lokasi Sekolah" :value="$profil->maps ?? ''" pesan="Wajib Diisi" hint="Tempel kode embed dari Google Maps (Bagikan → Sematkan peta)." span />
                        </div>
                    </section>

                    <section class="admin-section">
                        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">article</span>Konten Profil</h2>
                        <div class="admin-fields">
                            <x-form.field name="deskripsi" type="textarea" label="Deskripsi Singkat Sekolah" class="textarea-tinymce" :value="$profil->deskripsi ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="visi_sekolah" type="textarea" label="Visi Sekolah" class="textarea-tinymce" :value="$profil->visi_sekolah ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="misi_sekolah" type="textarea" label="Misi Sekolah" class="textarea-tinymce" :value="$profil->misi_sekolah ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="kata_sambutan_kepsek" type="textarea" label="Kata Sambutan Kepala Sekolah" class="textarea-tinymce" :value="$profil->kata_sambutan_kepsek ?? ''" pesan="Wajib Diisi" />
                        </div>
                    </section>

                    <section class="admin-section">
                        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">groups</span>Siswa &amp; Guru</h2>
                        <div class="admin-fields cols-2">
                            <x-form.field name="jumlah_siswa_perempuan" type="number" min="0" label="Jumlah Siswa Perempuan" placeholder="Masukkan Jumlah Siswa Perempuan di Sekolah" :value="$jumlah_siswa['p'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="jumlah_siswa_laki" type="number" min="0" label="Jumlah Siswa Laki-laki" placeholder="Masukkan Jumlah Siswa Laki-Laki di Sekolah" :value="$jumlah_siswa['l'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="jumlah_guru_perempuan" type="number" min="0" label="Jumlah Guru Perempuan" placeholder="Masukkan Jumlah Guru Perempuan di Sekolah" :value="$jumlah_guru['p'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="jumlah_guru_laki" type="number" min="0" label="Jumlah Guru Laki Laki" placeholder="Masukkan Jumlah Guru Laki-Laki di Sekolah" :value="$jumlah_guru['l'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="jumlah_guru_sertifikasi" type="number" min="0" label="Jumlah Guru Sertifikasi" placeholder="Masukkan Jumlah Guru sertifikasi di Sekolah" :value="$profil->jumlah_guru_sertifikasi ?? ''" pesan="Wajib Diisi" span />
                        </div>
                        <p class="mt-6 mb-3 text-sm font-bold text-mw-navy">Pendidikan Akhir Guru</p>
                        <div class="admin-fields cols-2 xl:!grid-cols-4">
                            <x-form.field name="pendik_akhir_guru_smp" type="number" min="0" label="SMP" placeholder="Jumlah guru" :value="$pendik_akhir_guru['smp'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="pendik_akhir_guru_sma" type="number" min="0" label="SMA/K" placeholder="Jumlah guru" :value="$pendik_akhir_guru['sma'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="pendik_akhir_guru_s1" type="number" min="0" label="S1" placeholder="Jumlah guru" :value="$pendik_akhir_guru['s1'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="pendik_akhir_guru_s2" type="number" min="0" label="S2" placeholder="Jumlah guru" :value="$pendik_akhir_guru['s2'] ?? ''" pesan="Wajib Diisi" />
                        </div>
                    </section>

                    <section class="admin-section">
                        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">emoji_events</span>Prestasi</h2>
                        <p class="mb-3 text-sm font-bold text-mw-navy">Prestasi Akademik</p>
                        <div class="admin-fields cols-3">
                            <x-form.field name="prestasi_akademik_kota" type="number" min="0" label="Tingkat Kota" placeholder="Jumlah prestasi" :value="$prestasi_akademik['kota'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="prestasi_akademik_provinsi" type="number" min="0" label="Tingkat Provinsi" placeholder="Jumlah prestasi" :value="$prestasi_akademik['provinsi'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="prestasi_akademik_nasional" type="number" min="0" label="Tingkat Nasional" placeholder="Jumlah prestasi" :value="$prestasi_akademik['nasional'] ?? ''" pesan="Wajib Diisi" />
                        </div>
                        <p class="mt-6 mb-3 text-sm font-bold text-mw-navy">Prestasi Non Akademik</p>
                        <div class="admin-fields cols-3">
                            <x-form.field name="prestasi_non_akademik_kota" type="number" min="0" label="Tingkat Kota" placeholder="Jumlah prestasi" :value="$prestasi_non_akademik['kota'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="prestasi_non_akademik_provinsi" type="number" min="0" label="Tingkat Provinsi" placeholder="Jumlah prestasi" :value="$prestasi_non_akademik['provinsi'] ?? ''" pesan="Wajib Diisi" />
                            <x-form.field name="prestasi_non_akademik_nasional" type="number" min="0" label="Tingkat Nasional" placeholder="Jumlah prestasi" :value="$prestasi_non_akademik['nasional'] ?? ''" pesan="Wajib Diisi" />
                        </div>
                    </section>
                </div>

                <aside class="admin-form-panel">
                    <x-form.select name="akreditasi" label="Akreditasi" :options="$opsiAkreditasi" :value="$profil->akreditasi ?? ''" kosong="Pilih Salah Satu" pesan="server" />

                    @foreach ([
                        ['gambar_kepsek', 'Foto Kepala Sekolah', 'kepsek', 'aspect-[4/5]'],
                        ['gambar_sekolah', 'Foto Sekolah', 'sekolah', 'aspect-[16/10]'],
                    ] as [$kolom, $judul, $folder, $rasio])
                        @php $ada = $profil && $profil->{$kolom} != ''; @endphp
                        <div class="form-group">
                            <label for="{{ $kolom }}" @class(['spmb-label', 'is-error' => $errors->has($kolom)])>{{ $judul }}</label>
                            <img id="preview-{{ $kolom }}" src="{{ $ada ? asset('storage/'.$folder.'/'.$profil->{$kolom}) : '' }}" alt="" @class(['mb-3 w-full rounded-xl object-cover ring-1 ring-mw-navy/10', $rasio, 'hidden' => !$ada]) onerror="this.onerror=null;this.src='{{ $noImage }}'">
                            <input @class(['admin-file', 'is-error' => $errors->has($kolom)]) id="{{ $kolom }}" name="{{ $kolom }}" type="file" accept=".png,.jpg,.jpeg,image/png,image/jpeg" data-preview="preview-{{ $kolom }}">
                            <p class="mt-1.5 text-[13px] text-mw-navy/55">PNG atau JPG dengan size max.2MB .{{ $ada ? ' Kosongkan bila tidak ingin mengganti.' : '' }}</p>
                            @error($kolom)
                                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="admin-actions border-t border-mw-navy/8 pt-4">
                        <button type="submit" name="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan</button>
                        <a href="{{ route('profile.show', $sekolah->uuid) }}" class="admin-btn-ghost">Batal</a>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    <script type="text/javascript">
        tinymce.init({
            selector: ".textarea-tinymce",
            theme: 'silver',
            plugins:
                "anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount",
            toolbar1:
                "undo redo | blocks fontfamily fontsize | bold italic underline strikethrough removeformat",
            toolbar2:
                "link image media table mergetags | hecklist numlist bullist indent outdent | align lineheight",
        });
        // Pratinjau foto yang dipilih sebelum disimpan
        document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                const img = document.getElementById(this.dataset.preview);
                if (!file || !img) return;
                img.src = URL.createObjectURL(file);
                img.classList.remove('hidden');
            });
        });
    </script>
@endsection
