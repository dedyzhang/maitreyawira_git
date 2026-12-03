@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Tambah Lowongan Kerja</h1>
        <p class="admin-subtitle">Lowongan yang berstatus Dibuka akan tampil di halaman Lowongan Kerja pada website sekolah</p>
        <div class="admin-divider"></div>

        <div>
            <form method="post" action="{{ route('lowongan.store') }}">
                @csrf
                @include('lowongan._form', ['lowongan' => null])
            </form>
        </div>
    </div>
@endsection
