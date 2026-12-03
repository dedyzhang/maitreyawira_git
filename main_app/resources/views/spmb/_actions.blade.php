{{-- Bilah tombol simpan form SPMB admin (menempel di bawah layar saat discroll) --}}
<div class="sticky bottom-4 z-10 mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white/95 px-5 py-4 shadow-lg ring-1 shadow-mw-navy/10 ring-mw-navy/8 backdrop-blur">
    <p class="hidden text-sm text-mw-navy/60 sm:block">Periksa kembali data sebelum menyimpan.</p>
    <div class="admin-actions">
        <a href="{{ route('spmb.show', $sekolah->uuid) }}" class="admin-btn-ghost">Batal</a>
        <button type="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>{{ $label }}</button>
    </div>
</div>
<script type="module">
    $('.mask-phone').mask('0000-0000-00000');
    $('#rt_rw').mask('000 / 000');
</script>
