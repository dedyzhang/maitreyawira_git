@extends('layouts.mainhome')

@section('container')
    <x-page-banner :image="Vite::asset('resources/images/header/spmb.png')" img-class="background-horizontalscroll" :title="'SPMB '.$sekolah->kode" subtitle="Sistem Penerimaan Siswa Baru" />

    <section>
        <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8 lg:py-24">
            <h2 class="mw-h3">Daftar Calon Siswa SPMB {{$sekolah->kode}}</h2>
            <p class="mw-body mt-3">Gunakan Fitur Cari untuk memudahkan dalam pencarian nama calon siswa</p>
            <div class="mt-10 rounded-3xl bg-white p-4 ring-1 ring-mw-navy/10 sm:p-6">
                <div class="relative overflow-x-auto">
                    <table class="w-full text-left text-sm text-mw-navy/80 rtl:text-right" id="table-sekolah">
                        <thead class="bg-mw-mist text-xs font-bold text-mw-navy">
                            <tr>
                                <th class="px-5 py-3.5">No</th>
                                <th class="px-5 py-3.5">Nama Siswa</th>
                                <th class="px-5 py-3.5">ID SPMB</th>
                                <th class="px-5 py-3.5">Gelombang</th>
                                <th class="px-5 py-3.5">Tanggal Daftar</th>
                                <th class="px-5 py-3.5">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($spmb_siswa as $siswa)
                                @php
                                    $data_siswa = unserialize($siswa->biodata);
                                    $nama_siswa = $data_siswa['nama'];
                                    if($siswa->dokumen != "") {
                                        $jumlah_berkas = count(unserialize($siswa->dokumen));
                                    } else {
                                        $jumlah_berkas = 0;
                                    }
                                @endphp
                                <tr class="border-b border-mw-navy/8 bg-white hover:bg-mw-mist/60">
                                    <td class="px-5 py-3.5">{{$loop->iteration}}</td>
                                    <td class="px-5 py-3.5 font-semibold text-mw-navy">{{ $nama_siswa }}</td>
                                    <td class="px-5 py-3.5">{{ $siswa->nis }}</td>
                                    <td class="px-5 py-3.5">{{ $siswa->gelombang }}</td>
                                    <td class="px-5 py-3.5">{{ $siswa->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-5 py-3.5">
                                        @if ($jumlah_berkas == 0)
                                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-200">Berkas Masih Belum diupload</span>
                                        @elseif($jumlah_berkas < $total_berkas)
                                            <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">Berkas Masih Belum Lengkap</span>
                                        @elseif($jumlah_berkas == $total_berkas)
                                            <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 ring-1 ring-green-200">Berkas Sudah Lengkap</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <x-spmb-strip />
@endsection
