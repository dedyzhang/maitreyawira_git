{{--
    Form berita (Tambah & Edit).
    $berita: model saat edit / null saat tambah. $sekolah: daftar unit. $superadmin: bool.
--}}
@php
    $tingkatTerpilih = old('tingkat', $berita?->tingkat ?? ($superadmin ? null : auth()->user()->tingkat));
@endphp
<div class="admin-form has-panel">
    <div class="admin-form-main">
        <x-form.field name="judul" label="Judul Berita" required placeholder="Masukkan Judul Berita" :value="$berita?->judul" pesan="server" />

        <div class="form-group">
            <label for="textarea-tinymce" @class(['spmb-label', 'is-error' => $errors->has('isi')])>Isi Berita <span class="text-mw-red">*</span></label>
            <textarea id="textarea-tinymce" name="isi">{{ old('isi', $berita?->isi) }}</textarea>
            @error('isi')
                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="admin-form-panel">
        <div class="form-group">
            <label for="tingkat" @class(['spmb-label', 'is-error' => $errors->has('tingkat')])>Tingkat @if($superadmin)<span class="text-mw-red">*</span>@endif</label>
            <select id="tingkat" name="tingkat" @class(['spmb-input', 'is-error' => $errors->has('tingkat')]) @disabled(!$superadmin || $berita)>
                <option value="">Pilih Salah Satu</option>
                @foreach ($sekolah as $item)
                    <option value="{{ $item->uuid }}" @selected($item->uuid == $tingkatTerpilih)>{{ $item->kode }} - {{ $item->nama }}</option>
                @endforeach
            </select>
            @if (!$superadmin || $berita)
                <p class="mt-1.5 text-[13px] text-mw-navy/55">{{ $berita ? 'Tingkat berita tidak dapat diubah.' : 'Berita otomatis tercatat untuk unit sekolah akun Anda.' }}</p>
            @endif
            @error('tingkat')
                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="gambar" @class(['spmb-label', 'is-error' => $errors->has('gambar')])>{{ $berita ? 'Ganti Gambar' : 'Upload Gambar' }} @if(!$berita)<span class="text-mw-red">*</span>@endif</label>
            <img id="preview-gambar" src="{{ $berita ? asset('storage/berita/'.$berita->gambar) : '' }}" alt="" @class(['mb-3 aspect-[16/10] w-full rounded-xl object-cover ring-1 ring-mw-navy/10', 'hidden' => !$berita]) onerror="this.onerror=null;this.src='{{ Vite::asset('resources/images/no_image.jpg') }}'">
            <input @class(['admin-file', 'is-error' => $errors->has('gambar')]) id="gambar" name="gambar" type="file" accept=".png,.jpg,.jpeg,image/png,image/jpeg">
            <p class="mt-1.5 text-[13px] text-mw-navy/55" id="file_input_help">PNG atau JPG dengan size max.2MB .{{ $berita ? ' Kosongkan bila tidak ingin mengganti gambar.' : '' }}</p>
            @error('gambar')
                <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
            @enderror
        </div>

        <div class="admin-actions border-t border-mw-navy/8 pt-4">
            <button type="submit" name="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan</button>
            <a href="{{ route('berita.index') }}" class="admin-btn-ghost">Batal</a>
        </div>
    </aside>
</div>
<script type="text/javascript">
    tinymce.init({
        selector: "#textarea-tinymce",
        theme: 'silver'
    });
    // Pratinjau gambar yang dipilih sebelum disimpan
    document.getElementById('gambar').addEventListener('change', function () {
        const file = this.files && this.files[0];
        const img = document.getElementById('preview-gambar');
        if (!file) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
    });
</script>
