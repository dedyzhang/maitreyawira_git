{{-- Kartu bagian formulir SPMB: ikon + judul, isi kolom dalam grid 2 kolom --}}
@props([
    'title',
    'icon' => 'edit_note',
])
<section {{ $attributes->class(['spmb-section']) }}>
    <header class="mb-5 flex items-center gap-3 border-b border-mw-navy/8 pb-4 sm:mb-6 sm:pb-5">
        <span class="grid size-10 shrink-0 sm:size-11 place-items-center rounded-2xl bg-mw-sky text-mw-blue">
            <span class="material-icons-round" aria-hidden="true">{{ $icon }}</span>
        </span>
        <h3 class="text-base font-extrabold tracking-tight text-mw-navy sm:text-lg">{{ $title }}</h3>
    </header>
    <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
        {{ $slot }}
    </div>
</section>
