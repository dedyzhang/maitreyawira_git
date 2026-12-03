@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Tambah Berita</h1>
        <p class="admin-subtitle">Halaman untuk mengatur Berita yang ingin dimasukkan didalam website sekolah</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('berita.store')}}" enctype="multipart/form-data">
            @csrf
            @include('berita._form', ['berita' => null, 'superadmin' => $user->access === 'superadmin'])
        </form>
    </div>
@endsection
