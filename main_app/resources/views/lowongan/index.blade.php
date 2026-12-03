@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Data Lowongan Kerja</h1>
        <p class="admin-subtitle">Halaman untuk mengatur lowongan kerja yang tampil di website sekolah</p>
        <div class="admin-divider"></div>
        @if(session('success'))
            <div id="alert-1" class="flex items-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 mt-3 w-full" role="alert">
                <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">Sukses!</span> {{ session('success') }}
                </div>
                <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-1" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        @endif
        <div class="mt-10 flex flex-wrap items-center gap-3">
            <a class="px-3 py-2 rounded-lg bg-amber-300 hover:bg-amber-400 focus:outline-0 focus:ring-5 focus:ring-amber-200" href="{{ route('lowongan.create') }}">Tambah Lowongan</a>
            <a class="px-3 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-800" href="{{ route('home.lowongan') }}" target="_blank" rel="noopener">Lihat di Website</a>
        </div>
        <div class="mt-5 relative overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500" id="table-sekolah">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3 min-w-48">Posisi</th>
                        <th class="px-6 py-3">Unit</th>
                        <th class="px-6 py-3">Jenis</th>
                        <th class="px-6 py-3">Batas Lamaran</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lowongan as $item)
                        <tr class="bg-white border-b hover:bg-gray-50 text-gray-950">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">{{ Str::limit($item->posisi, 60, '...') }}</td>
                            <td class="px-6 py-4">{{ $item->sekolah->kode ?? 'Semua Unit' }}</td>
                            <td class="px-6 py-4">{{ $item->jenis ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $item->batas_lamaran ? $item->batas_lamaran->format('d M Y') : '-' }}</td>
                            <td class="px-6 py-4">
                                @if ($item->status !== 'buka')
                                    <span class="inline-flex rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">Ditutup</span>
                                @elseif ($item->sudahLewatBatas())
                                    <span class="inline-flex rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-800">Lewat Batas</span>
                                @else
                                    <span class="inline-flex rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Dibuka</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex items-center gap-1">
                                <a href="{{ route('lowongan.edit', $item->uuid) }}" class="px-2 py-2 rounded-lg bg-amber-300 hover:bg-amber-400 focus:outline-0 focus:ring-5 focus:ring-amber-200 text-gray-900" title="Edit"><span class="material-icons-round" style="font-size:16px">edit</span></a>
                                <button type="button" data-uuid="{{ $item->uuid }}" class="px-2 py-2 rounded-lg bg-red-500 hover:bg-red-700 focus:outline-0 focus:ring-5 focus:ring-red-500 text-white hapus-data" title="Hapus"><span class="material-icons-round" style="font-size:16px">delete</span></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script type="module">
        $('#table-sekolah').on('click', '.hapus-data', function () {
            var uuid = $(this).data('uuid');
            var hapusData = () => {
                loading();
                var url = "{{ route('lowongan.destroy', ':id') }}";
                url = url.replace(':id', uuid);
                $.ajax({
                    type: "delete",
                    url: url,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function () {
                        removeLoading();
                        cAlert("green", "Berhasil", "Lowongan Berhasil Dihapus", true);
                    },
                    error: function () {
                        removeLoading();
                        cAlert("red", "Gagal", "Lowongan gagal dihapus. Silakan muat ulang halaman dan coba lagi.", true);
                    }
                });
            };
            cConfirm("Perhatian", "Apa anda yakin untuk menghapus lowongan ini", hapusData);
        });
    </script>
@endsection
