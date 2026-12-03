@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">INTERVIEW SPMB {{$sekolah->kode}}</h1>
        <p class="admin-subtitle">Halaman untuk mengatur Interview Siswa SPMB</p>
        <div class="admin-divider"></div>
        <div class="mt-6 flex flex-wrap gap-2">
            <a class="admin-btn-ghost" href="{{ route('spmb.cetak.interview',$sekolah->uuid) }}"><span class="material-icons-round !text-[18px]" aria-hidden="true">print</span>Cetak Hasil Interview</a>
        </div>
    </div>
    @if(session('success'))
        <div class="admin-card mt-5">
            <div id="alert-1" class="flex items-center p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 mt-3" role="alert">
                <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                </svg>
                <span class="sr-only">Info</span>
                <div>
                    <span class="font-medium">Sukses!</span> {!! session('success') !!}
                </div>
                
            </div>
        </div>
    @endif
    <div class="admin-card mt-5">
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-gray-500 text-left rtl:text-right text-gray-500" id="table-sekolah">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3"><span class="flex items-center">No <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                        </svg></span></th>
                        <th class="px-6 py-3"><span class="flex items-center">Nama Siswa<svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                        </svg></span></th>
                        <th class="px-6 py-3"><span class="flex items-center">ID SPMB <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                        </svg></span></th>
                        <th class="px-6 py-3"><span class="flex items-center">Gelombang <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                        </svg></span></th>
                        <th class="px-6 py-3"><span class="flex items-center">Status <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                        </svg></span></th>
                        <th class="px-6 py-3"><span class="flex items-center">Action <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                        </svg></span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($spmb_siswa as $siswa)
                        @php
                            $data_siswa = unserialize($siswa->biodata);
                            $nama_siswa = $data_siswa['nama'];
                            $interview = unserialize($siswa->interview);
                            if(isset($interview) && $interview != null) {
                                $class = "text-green-600";
                                $status_interview = "Sudah Mengisi Interview";
                            } else {
                                $class = "text-red-800";
                                $status_interview = "Belum Mengisi Interview";
                            }
                        @endphp
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-6 py-3">{{$loop->iteration}}</td>
                            <td class="px-6 py-3">{{ $nama_siswa }}</td>
                            <td class="px-6 py-3">{{ $siswa->nis }}</td>
                            <td class="px-6 py-3">{{ $siswa->gelombang }}</td>
                            <td class="px-6 py-3"><i class="{{ $class }}">{{ $status_interview }}</i></td>
                            <td class="px-6 py-3 gap-1 flex">
                                <a href="{{ route('spmb.interview.edit',$siswa->uuid) }}" class="px-2 py-2 rounded-lg bg-blue-500 hover:bg-blue-700 focus:outline-0 focus:ring-5 focus:ring-blue-500 text-white"><span class="material-icons-round" style="font-size:16px">edit</span></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script type="module">
        $('#table-sekolah').on('click','.hapus-siswa',function(){
            var id = $(this).data('siswa');
            cConfirm("Perhatian","Yakin untuk menghapus data Calon Siswa Bersangkutan",function() {
                loading();
                var url = "{{ route('spmb.delete',':id') }}";
                url = url.replace(':id',id);
                $.ajax({
                    type: "post",
                    url : url,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function(data) {
                        removeLoading();
                        cAlert("green","Berhasil","Data siswa berhasil dihapus",true);
                    },
                    error: function(data) {
                        console.log(data.responseText.message);
                    }
                    
                })
            })
        })
    </script>
@endsection