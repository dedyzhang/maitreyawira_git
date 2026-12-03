@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Edit Data Siswa SPMB {{ $sekolah->kode }}</h1>
        <p class="admin-subtitle">Ubah biodata calon siswa{{ !empty($siswa_form['nama']) ? ' '.$siswa_form['nama'] : '' }} (NIS {{ $siswa->nis }}). Kolom bertanda <span class="font-bold text-mw-red">*</span> wajib diisi.</p>
    </div>

    <form action="{{ route('spmb.update', $siswa->uuid) }}" method="POST" class="mt-5">
        @csrf
        @include('spmb._form')
        @include('spmb._actions', ['label' => 'Simpan Perubahan'])
    </form>
@endsection
