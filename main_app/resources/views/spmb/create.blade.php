@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Daftarkan Siswa SPMB {{ $sekolah->kode }}</h1>
        <p class="admin-subtitle">Pendaftaran calon siswa baru melalui admin. Kolom bertanda <span class="font-bold text-mw-red">*</span> wajib diisi.</p>
    </div>

    <form action="{{ route('spmb.store', $sekolah->uuid) }}" method="POST" class="mt-5">
        @csrf
        @include('spmb._form', ['siswa_form' => null])
        @include('spmb._actions', ['label' => 'Daftar & Kirim Formulir Ke Sekolah'])
    </form>
@endsection
