@extends('layouts.main')

@section('container')
    @php $biodataSiswa = @unserialize($spmb_siswa->biodata) ?: []; @endphp
    <div class="admin-card">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="admin-title">Upload Berkas SPMB {{ $sekolah->kode }}</h1>
                <p class="admin-subtitle">Mengunggah berkas untuk {{ $biodataSiswa['nama'] ?? 'calon siswa' }} (NIS {{ $spmb_siswa->nis }})</p>
            </div>
            <a href="{{ route('spmb.show', $sekolah->uuid) }}" class="admin-btn-ghost"><span class="material-icons-round !text-[18px]" aria-hidden="true">arrow_back</span>Kembali</a>
        </div>
    </div>
    @include('spmb._berkas', [
        'storeUrl' => route('spmb.admin.upload.store', $spmb_siswa->uuid),
        'deleteUrl' => route('spmb.admin.upload.delete', $spmb_siswa->uuid),
    ])
@endsection
