@extends('layouts.main')

@section('container')
<div class="admin-card">
    <h1 class="admin-title">Data Profile Sekolah</h1>
    <p class="admin-subtitle">Halaman untuk mengatur Profile Sekolah Naungan</p>
    <div class="admin-divider"></div>
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($sekolah as $item)
            @php
                [$tone, $jenjang] = match (true) {
                    str_starts_with($item->kode, 'KBTK') => ['tone-kbtk', 'KB/TK'],
                    str_starts_with($item->kode, 'SD') => ['tone-sd', 'SD'],
                    str_starts_with($item->kode, 'SMP') => ['tone-smp', 'SMP'],
                    str_starts_with($item->kode, 'SMA') => ['tone-sma', 'SMA'],
                    default => ['tone-smk', 'SMK'],
                };
            @endphp
            <a href="{{ route('profile.show',$item->uuid) }}" class="school-tile {{ $tone }} group !min-h-0 !gap-5">
                <span class="school-level self-start" aria-hidden="true">{{ $jenjang }}</span>
                <span>
                    <span class="block text-base/snug font-bold text-mw-navy">{{$item->nama}}</span>
                    <span class="mt-2 inline-flex items-center gap-1 text-sm font-bold text-mw-blue group-hover:text-mw-navy">Lihat Profile <span class="material-icons-round !text-[18px]" aria-hidden="true">arrow_forward</span></span>
                </span>
            </a>
        @endforeach
    </div>
</div>
@endsection
