@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Edit Admin</h1>
        <p class="admin-subtitle">Halaman untuk mengatur data admin yang dapat mengakses aplikasi ini</p>
        <div class="admin-divider"></div>

        <form method="post" action="{{ route('user.update',$user->uuid)}}">
            @method('PUT')
            @csrf
            @include('user._form')
        </form>
    </div>
@endsection
