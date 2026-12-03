@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Upload Berkas SPMB {{ $sekolah->kode }}</h1>
        <p class="admin-subtitle">Halaman untuk mengupload/menggungah Berkas SPMB</p>
    </div>
    @include('spmb._berkas', [
        'storeUrl' => route('spmb.siswa.upload.store'),
        'deleteUrl' => route('spmb.siswa.delete.berkas'),
    ])
@endsection
