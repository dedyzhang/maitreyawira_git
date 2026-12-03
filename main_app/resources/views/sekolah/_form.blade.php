{{-- Form data sekolah (Tambah & Edit). $sekolah: model saat edit / null saat tambah. --}}
<div class="admin-form max-w-2xl">
    <section class="admin-section">
        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">domain</span>Identitas Sekolah</h2>
        <div class="admin-fields">
            <x-form.field name="nama" label="Nama Sekolah" required placeholder="Masukkan Nama Sekolah" :value="$sekolah?->nama" pesan="Wajib Diisi" />
            @if ($sekolah)
                <x-form.field name="kode" label="Kode Sekolah" placeholder="Masukkan Kode Sekolah" :value="$sekolah->kode" disabled hint="Kode sekolah tidak dapat diubah." pesan="Wajib Diisi" />
            @else
                <x-form.field name="kode" label="Kode Sekolah" required placeholder="Masukkan Kode Sekolah" hint="*) Kode dalam Huruf Kapital" pesan="Wajib Diisi" />
            @endif
        </div>
    </section>
    <section class="admin-section">
        <h2 class="admin-section-title"><span class="material-icons-round" aria-hidden="true">contact_phone</span>Alamat & Kontak</h2>
        <div class="admin-fields">
            <x-form.field name="alamat" type="textarea" label="Alamat Sekolah" required placeholder="Masukkan Alamat Sekolah" :value="$sekolah?->alamat" pesan="Wajib Diisi" />
            <div class="admin-fields cols-2">
                <x-form.field name="contact" label="Kontak Sekolah" required placeholder="Masukkan Kontak Sekolah" :value="$sekolah?->contact" hint="Nomor ini tampil di halaman Kontak website." pesan="Wajib Diisi" />
                <x-form.field name="email" label="Email Sekolah" required placeholder="Masukkan Email Sekolah" :value="$sekolah?->email" pesan="Wajib Diisi dan Harus Berformat Email" />
            </div>
        </div>
    </section>
    <div class="admin-actions border-t border-mw-navy/8 pt-5">
        <button type="submit" name="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan</button>
        <a href="{{ route('sekolah.index') }}" class="admin-btn-ghost">Batal</a>
    </div>
</div>
