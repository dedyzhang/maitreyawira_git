@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Edit Berita</h1>
        <p class="admin-subtitle">Halaman untuk mengatur Berita yang ingin dimasukkan didalam website sekolah</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('berita.update',$berita->uuid)}}" enctype="multipart/form-data">
            @method('put')
            @csrf
            @include('berita._form', ['superadmin' => auth()->user()->access === 'superadmin'])
        </form>
    </div>
@endsection
