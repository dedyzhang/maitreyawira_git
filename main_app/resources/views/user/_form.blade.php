{{-- Form admin (Tambah & Edit). $user: model saat edit / null saat tambah. $sekolah: daftar unit. --}}
@php
    $opsiSekolah = $sekolah->mapWithKeys(fn ($s) => [$s->uuid => $s->kode.' - '.$s->nama])->all();
@endphp
<div class="admin-form max-w-2xl">
    <section class="admin-section">
        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">badge</span>Data Admin</h2>
        <div class="admin-fields">
            <x-form.field name="name" label="Nama Karyawan" required placeholder="Masukkan Nama Anda" :value="$user?->name" pesan="Wajib Diisi" />
            @if ($user)
                <x-form.field name="nik" type="number" label="Nomor Induk Karyawan" placeholder="Masukkan Nomor Induk Karyawan Anda" :value="$user->username" readonly hint="Nomor Induk Karyawan dipakai untuk login dan tidak dapat diubah." pesan="Wajib Diisi & NIK tidak boleh sama" />
            @else
                <x-form.field name="nik" type="number" label="Nomor Induk Karyawan" required placeholder="Masukkan Nomor Induk Karyawan Anda" hint="Dipakai sebagai username saat login." pesan="Wajib Diisi & NIK tidak boleh sama" />
            @endif
            <x-form.select name="tingkat" label="Tingkat" required :options="$opsiSekolah" :value="$user?->tingkat" kosong="Pilih Salah Satu" pesan="Wajib Diisi" hint="Admin hanya dapat mengelola data unit sekolah ini." />
        </div>
    </section>
    <div class="admin-actions border-t border-mw-navy/8 pt-5">
        <button type="submit" name="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan</button>
        <a href="{{ route('user.index') }}" class="admin-btn-ghost">Batal</a>
    </div>
</div>
