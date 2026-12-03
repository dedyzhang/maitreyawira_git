{{--
    Form lowongan (dipakai halaman Tambah & Edit).
    $lowongan: model saat edit, null saat tambah. $user: akun yang login. $sekolah: daftar unit.
--}}
@php
    $nilai = fn ($kolom, $bawaan = null) => old($kolom, $lowongan?->{$kolom} ?? $bawaan);
    $unitAdmin = $sekolah->firstWhere('uuid', $user->tingkat);
    $opsiUnit = $sekolah->mapWithKeys(fn ($s) => [$s->uuid => $s->nama])->all();
    $opsiJenis = array_combine(\App\Models\Lowongan::JENIS, \App\Models\Lowongan::JENIS);
@endphp
<div class="admin-form has-panel">
    <div class="admin-form-main">
        <x-form.field name="posisi" label="Posisi / Jabatan" required maxlength="150" placeholder="Contoh: Guru Matematika SMP" :value="$lowongan?->posisi" pesan="server" />

        <div class="form-group">
            <label for="textarea-tinymce" @class(['spmb-label', 'is-error' => $errors->has('deskripsi')])>Deskripsi, Kualifikasi & Tanggung Jawab <span class="text-mw-red">*</span></label>
            <textarea id="textarea-tinymce" name="deskripsi">{{ $nilai('deskripsi') }}</textarea>
            @error('deskripsi')
                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
            @enderror
        </div>

        <x-form.field name="cara_melamar" type="textarea" label="Cara Melamar" rows="4" maxlength="2000" placeholder="Contoh: Kirim CV dan surat lamaran ke email sekolah paling lambat tanggal batas lamaran." :value="$lowongan?->cara_melamar" pesan="server" />
    </div>

    <aside class="admin-form-panel">
        @if ($user->access === 'superadmin')
            <x-form.select name="id_sekolah" label="Unit Sekolah" :options="$opsiUnit" :value="$lowongan?->id_sekolah" kosong="Semua Unit (Yayasan / Umum)" pesan="server" />
        @else
            <x-form.field name="unit_tampil" id="id_sekolah" label="Unit Sekolah" :value="$unitAdmin->nama ?? '-'" disabled hint="Lowongan otomatis tercatat untuk unit sekolah akun Anda." />
        @endif

        <x-form.select name="jenis" label="Jenis Pekerjaan" :options="$opsiJenis" :value="$lowongan?->jenis" kosong="Pilih Salah Satu" pesan="server" />

        <x-form.field name="batas_lamaran" type="date" label="Batas Lamaran" :value="$lowongan?->batas_lamaran?->format('Y-m-d')" hint="Kosongkan bila tidak ada batas. Setelah tanggal ini lewat, lowongan otomatis tidak tampil di website." pesan="server" />

        <div class="form-group">
            <span @class(['spmb-label', 'is-error' => $errors->has('status')])>Status <span class="text-mw-red">*</span></span>
            <div class="grid gap-2">
                @foreach (\App\Models\Lowongan::STATUS as $kunci => $label)
                    <label class="consent-card !py-3">
                        <input type="radio" name="status" value="{{ $kunci }}" class="mt-0.5 size-4 text-mw-blue" @checked($nilai('status', 'buka') === $kunci)>
                        <span class="text-sm">
                            <span class="block font-bold text-mw-navy">{{ $label }}</span>
                            <span class="block text-mw-navy/60">{{ $kunci === 'buka' ? 'Tampil di website' : 'Disembunyikan dari website' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('status')
                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
            @enderror
        </div>

        <div class="admin-actions border-t border-mw-navy/8 pt-4">
            <button type="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan</button>
            <a href="{{ route('lowongan.index') }}" class="admin-btn-ghost">Batal</a>
        </div>
    </aside>
</div>
<script type="text/javascript">
    tinymce.init({
        selector: "#textarea-tinymce",
        theme: 'silver'
    });
</script>
