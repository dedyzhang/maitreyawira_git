{{-- Pita motto "Bright Hearts / Bright Mind / Bright Future" — dipakai di beranda dan Visi Misi --}}
<section {{ $attributes->class(['relative overflow-hidden bg-mw-blue text-white']) }}>
    <x-logo-stars class="pointer-events-none absolute -right-6 -top-4 w-64 opacity-90 md:right-10 md:w-80" />
    <div class="relative mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-28">
        <h2 class="title-sentence mw-h2 text-white">MOTTO SEKOLAH </h2>
        <div class="mt-10 grid grid-cols-3 gap-3 sm:mt-14 sm:gap-8">
            <div class="reveal-250 flex flex-col items-center gap-3 text-center sm:items-start sm:gap-5 sm:text-left">
                <x-blob-medallion color="yellow" icon="emoji_emotions" />
                <p class="mw-motto">Bright Hearts</p>
            </div>
            <div class="reveal-500 flex flex-col items-center gap-3 text-center sm:items-start sm:gap-5 sm:text-left">
                <x-blob-medallion color="blue" icon="emoji_objects" />
                <p class="mw-motto">Bright Mind</p>
            </div>
            <div class="reveal-750 flex flex-col items-center gap-3 text-center sm:items-start sm:gap-5 sm:text-left">
                <x-blob-medallion color="red" icon="emoji_events" icon-size="!text-[30px] sm:!text-[50px] lg:!text-[64px]" />
                <p class="mw-motto">Bright Future</p>
            </div>
        </div>
    </div>
</section>
