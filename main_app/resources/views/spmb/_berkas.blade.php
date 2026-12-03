{{--
    Daftar kartu upload berkas SPMB (dipakai halaman admin & siswa).
    $berkas_array: berkas yang diminta sekolah. $siswa_berkas: berkas yang sudah diunggah.
    $storeUrl: tujuan form upload. $deleteUrl: endpoint hapus berkas (AJAX).
--}}
@php
    $jumlahBerkas = count($berkas_array);
    $sudahUpload = collect($berkas_array)->filter(fn ($b) => collect($siswa_berkas)->contains('nama_berkas', $b['nama_berkas']))->count();
@endphp
<div class="admin-card mt-5">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold tracking-tight text-mw-navy">Form Upload Berkas Siswa</h2>
            <p class="mt-1 text-sm text-mw-navy/60">Uploadlah Dokumen Sesuai dengan ketentuannya. Format gambar, maksimal 5 MB per berkas.</p>
        </div>
        @if ($jumlahBerkas)
            <div class="min-w-48">
                <div class="flex items-baseline justify-between text-sm">
                    <span class="font-semibold text-mw-navy/70">Kelengkapan</span>
                    <span class="font-extrabold text-mw-navy">{{ $sudahUpload }}/{{ $jumlahBerkas }}</span>
                </div>
                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-mw-sky">
                    <div class="h-full rounded-full {{ $sudahUpload === $jumlahBerkas ? 'bg-emerald-500' : 'bg-mw-blue' }}" style="width: {{ round($sudahUpload / $jumlahBerkas * 100) }}%"></div>
                </div>
            </div>
        @endif
    </div>

    @error('file_berkas')
        <div class="mt-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <span class="material-icons-round !text-[20px] text-red-500" aria-hidden="true">error</span>
            <p><span class="font-bold">Error!</span> {{ $message }}</p>
        </div>
    @enderror

    @if (!$jumlahBerkas)
        <div class="mt-6 rounded-2xl border border-dashed border-mw-navy/15 bg-mw-mist px-6 py-10 text-center text-sm text-mw-navy/60">
            Sekolah belum menentukan berkas yang perlu diunggah.
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($berkas_array as $item)
            @php
                $nama_berkas = $item['nama_berkas'];
                $berkas_ini = current(array_filter($siswa_berkas, function ($elem) use ($nama_berkas) {
                    return $elem['nama_berkas'] == $nama_berkas;
                }));
            @endphp
            <div class="flex flex-col rounded-2xl bg-white p-4 ring-1 ring-mw-navy/10">
                <div class="flex items-start gap-3">
                    <span @class([
                        'grid size-9 shrink-0 place-items-center rounded-xl text-sm font-extrabold',
                        'bg-emerald-50 text-emerald-600' => $berkas_ini,
                        'bg-mw-sky text-mw-blue' => !$berkas_ini,
                    ])>
                        @if ($berkas_ini)
                            <span class="material-icons-round !text-[20px]" aria-hidden="true">check</span>
                        @else
                            {{ $loop->iteration }}
                        @endif
                    </span>
                    <div class="min-w-0">
                        <p class="font-bold text-mw-navy">{{ $item['nama_berkas'] }}</p>
                        <p class="mt-0.5 text-[13px]/5 text-mw-navy/60">{{ $item['deskripsi_berkas'] }}</p>
                    </div>
                </div>

                <form action="{{ $storeUrl }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-1 flex-col">
                    @csrf
                    <div class="input-group flex flex-1 flex-col">
                        @if (session('success'.$item['nama_berkas']))
                            <div class="mb-3 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800" role="alert">
                                <span class="material-icons-round !text-[18px]" aria-hidden="true">check_circle</span>
                                <span><span class="font-bold">Sukses!</span> Berkas berhasil diupload</span>
                            </div>
                        @endif

                        <input type="hidden" name="nama_berkas" value="{{ $item['nama_berkas'] }}" />
                        @if ($berkas_ini)
                            <div class="image-box overflow-hidden rounded-xl bg-mw-mist ring-1 ring-mw-navy/8">
                                <img class="h-52 w-full object-contain" src="{{ asset('storage/'.$berkas_ini['lokasi_berkas']) }}" alt="{{ $item['nama_berkas'] }}">
                            </div>
                            <div class="mt-auto pt-3">
                                <button type="button" data-file="{{ $berkas_ini['nama_berkas'] }}" class="hapus_berkas inline-flex w-full items-center justify-center gap-1.5 rounded-full border border-red-200 bg-white px-4 py-2 text-sm font-bold text-mw-red transition hover:bg-red-50">
                                    <span class="material-icons-round !text-[18px]" aria-hidden="true">delete</span>Hapus Gambar
                                </button>
                            </div>
                        @else
                            <label for="file-berkas{{ $loop->iteration }}" class="flex h-52 cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-mw-blue/25 bg-mw-mist px-4 text-center transition hover:border-mw-blue/50 hover:bg-mw-sky">
                                <span class="grid size-11 place-items-center rounded-full bg-white text-mw-blue shadow-sm">
                                    <span class="material-icons-round" aria-hidden="true">cloud_upload</span>
                                </span>
                                <span class="mt-3 text-sm font-bold text-mw-navy">Klik Disini untuk Upload</span>
                                <span class="mt-1 text-xs text-mw-navy/55">Format PNG / JPG (Max. 5mb)</span>
                                <input id="file-berkas{{ $loop->iteration }}" name="file_berkas" type="file" accept=".png,.jpg,.jpeg,image/png,image/jpeg" class="hidden berkas-file" />
                            </label>
                            <div class="file_name mt-3 hidden items-center gap-2 rounded-lg bg-mw-sky px-3 py-2 text-mw-navy">
                                <span class="material-icons-round !text-[18px] text-mw-blue" aria-hidden="true">insert_drive_file</span>
                                <i class="nama_file truncate text-sm not-italic"></i>
                            </div>
                            <div class="button-place mt-auto pt-3">
                                <button type="submit" class="admin-btn w-full justify-center"><span class="material-icons-round !text-[18px]" aria-hidden="true">upload</span>Upload Berkas</button>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
<script type="module">
    $('.berkas-file').on('change', function () {
        var fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).closest('.input-group').find('.file_name .nama_file').text(fileName);
            $(this).closest('.input-group').find('.file_name').removeClass('hidden').addClass('flex');
        }
    });
    $('.hapus_berkas').on('click', function () {
        var file = $(this).data('file');
        cConfirm("Perhatian", "Yakin untuk menghapus gambar ini", function () {
            loading();
            $.ajax({
                type: "post",
                url: "{{ $deleteUrl }}",
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                data: {'berkas': file},
                success: function (data) {
                    removeLoading();
                    cAlert("green", "Berhasil", "Gambar Berhasil Dihapus", true);
                },
                error: function (data) {
                    removeLoading();
                    console.log(data.responseJSON ? data.responseJSON.message : data.responseText);
                }
            });
        });
    });
</script>
