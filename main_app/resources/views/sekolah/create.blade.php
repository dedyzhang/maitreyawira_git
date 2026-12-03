@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Tambah Sekolah</h1>
        <p class="admin-subtitle">Halaman untuk mengatur data Sekolah Naungan</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('sekolah.store') }}">
            @csrf
            @include('sekolah._form', ['sekolah' => null])
        </form>
    </div>
@endsection
