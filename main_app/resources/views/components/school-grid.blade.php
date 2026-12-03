{{--
    Grid 8 unit sekolah Maitreyawira. Warna label menandai jenjang.
    $route: nama route tujuan, menerima kode sekolah huruf kecil (mis. 'home.profile').
--}}
@props(['route' => 'home.profile'])
@php
    $sekolahKami = [
        ['kode' => 'kbtk',   'level' => 'KB/TK', 'tone' => 'tone-kbtk', 'kampus' => 'Tanjungpinang'],
        ['kode' => 'sd',     'level' => 'SD',    'tone' => 'tone-sd',   'kampus' => 'Tanjungpinang'],
        ['kode' => 'smp',    'level' => 'SMP',   'tone' => 'tone-smp',  'kampus' => 'Tanjungpinang'],
        ['kode' => 'sma',    'level' => 'SMA',   'tone' => 'tone-sma',  'kampus' => 'Tanjungpinang'],
        ['kode' => 'smk',    'level' => 'SMK',   'tone' => 'tone-smk',  'kampus' => 'Tanjungpinang'],
        ['kode' => 'kbtkbc', 'level' => 'KB/TK', 'tone' => 'tone-kbtk', 'kampus' => 'Bintan Center'],
        ['kode' => 'sdbc',   'level' => 'SD',    'tone' => 'tone-sd',   'kampus' => 'Bintan Center'],
        ['kode' => 'smpbc',  'level' => 'SMP',   'tone' => 'tone-smp',  'kampus' => 'Bintan Center'],
    ];
@endphp
<div {{ $attributes->class(['grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:gap-5']) }}>
    @foreach ($sekolahKami as $s)
        <a href="{{ route($route, $s['kode']) }}" class="school-tile {{ $s['tone'] }}">
            <div class="flex items-start justify-between gap-4">
                <span class="school-level" aria-hidden="true">{{ $s['level'] }}</span>
                <img class="size-8 sm:size-10" src="{{ Vite::asset('resources/images/logo.png') }}" alt="" />
            </div>
            <div>
                <p class="text-[15px]/snug font-bold text-mw-navy sm:text-lg/snug"><span class="sr-only">{{ $s['level'] }} </span>Maitreyawira</p>
                <p class="mt-0.5 text-xs font-medium text-mw-navy/60 sm:text-[15px]">{{ $s['kampus'] }}</p>
            </div>
        </a>
    @endforeach
</div>
