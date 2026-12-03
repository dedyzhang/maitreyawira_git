@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">INTERVIEW SPMB</h1>
        <p class="admin-subtitle">Halaman untuk mengatur data INTERVIEW SPMB</p>
        <div class="admin-divider"></div>
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($sekolah as $item)
                <div class="col-span-4 sm:col-span-4 md:col-span-2 lg:col-span-1 xl:col-span-1 flex justify-center">
                    <div class="admin-unit-card">
                        <span class="admin-unit-icon material-icons-round" aria-hidden="true">apartment</span>
                        <h5 class="admin-unit-name">{{$item->nama}}</h5>
                        <a href="{{ route('spmb.interview.show',$item->uuid) }}" class="admin-unit-link">Lihat Interview</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
@endsection