@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Edit Data Sekolah</h1>
        <p class="admin-subtitle">Halaman untuk mengatur data Sekolah Naungan</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('sekolah.update',$sekolah->uuid) }}">
            @method('PUT')
            @csrf
            @include('sekolah._form')
        </form>
    </div>
@endsection
