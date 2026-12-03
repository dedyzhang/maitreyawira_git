@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Tambah Admin</h1>
        <p class="admin-subtitle">Halaman untuk mengatur data admin yang dapat mengakses aplikasi ini</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('user.store')}}">
            @csrf
            @include('user._form', ['user' => null])
        </form>
    </div>
@endsection
