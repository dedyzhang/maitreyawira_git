@extends('layouts.main')

@section('container')
    @php $biodataSiswa = @unserialize($siswa->biodata) ?: []; @endphp
    <div class="admin-card">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="admin-title">Interview SPMB {{ $sekolah->kode }}</h1>
                <p class="admin-subtitle">Isi jawaban interview untuk {{ $biodataSiswa['nama'] ?? 'calon siswa' }} (NIS {{ $siswa->nis }}). Semua pertanyaan wajib dijawab.</p>
            </div>
            <a class="admin-btn-ghost" href="{{ route('spmb.cetak.siswa',$sekolah->uuid) }}"><span class="material-icons-round !text-[18px]" aria-hidden="true">print</span>Cetak Daftar Siswa</a>
        </div>
    </div>
    @if(session('success'))
        <div class="mt-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
            <span class="material-icons-round !text-[20px] text-emerald-500" aria-hidden="true">check_circle</span>
            <p><span class="font-bold">Sukses!</span> {!! session('success') !!}</p>
        </div>
    @endif
    <div class="admin-card mt-5">
        @if (empty($kuestioner_array))
            <div class="rounded-2xl border border-dashed border-mw-navy/15 bg-mw-mist px-6 py-10 text-center text-sm text-mw-navy/60">
                Belum ada pertanyaan interview. Tambahkan melalui menu Setting SPMB.
            </div>
        @endif
        <ol class="space-y-4">
        @foreach($kuestioner_array as $item)
            @php
                if($jawaban && count($jawaban) > 0) {
                    $jawaban_filter = current(array_filter($jawaban,function($elem) use ($item) {
                        return $elem['id_kuestioner'] == $item['id_kuestioner'];
                    }));
                } else {
                    $jawaban_filter = null;
                }
            @endphp
            <li class="rounded-2xl bg-mw-mist/60 p-4 ring-1 ring-mw-navy/8 sm:p-5" data-id="{{ $item['id_kuestioner'] }}">
                <div class="flex items-start gap-3">
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-white text-sm font-extrabold text-mw-blue ring-1 ring-mw-navy/10">{{ $loop->iteration }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="soal_kuestioner pt-1 font-bold text-mw-navy">{{$item['kuestioner']}}</p>
                        <div class="mt-3">
                            @switch($item['jenis'])
                                @case('teks')
                                    <input type="text" name="jawaban_{{ $item['id_kuestioner'] }}" id="jawaban_{{ $item['id_kuestioner'] }}" class="spmb-input" placeholder="Tulis jawaban" value="{{ isset($jawaban_filter) && $jawaban_filter != null ? $jawaban_filter['jawaban'] : '' }}">
                                    @break
                                @case('longteks')
                                    <textarea name="jawaban_{{ $item['id_kuestioner'] }}" id="jawaban_{{ $item['id_kuestioner'] }}" class="spmb-input" rows="3" placeholder="Tulis jawaban">{{ isset($jawaban_filter) && $jawaban_filter != null ? $jawaban_filter['jawaban'] : '' }}</textarea>
                                    @break
                                @case('option')
                                    <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                                        @foreach($item['opsi'] as $elem)
                                            <label for="opsi_{{$item['id_kuestioner']."_".$loop->iteration}}" class="choice-pill">
                                                <input id="opsi_{{$item['id_kuestioner']."_".$loop->iteration}}" type="radio" value="{{$elem}}" name="opsi_{{$item['id_kuestioner']}}" class="text-mw-blue" {{ isset($jawaban_filter) && $jawaban_filter != null && $jawaban_filter['jawaban'] == $elem ? 'checked' : '' }}>
                                                <span class="text-sm">{{$elem}}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @break
                                @case('checkbox')
                                    @php
                                        $jawaban_checkbox = (isset($jawaban_filter) && $jawaban_filter != null) ? $jawaban_filter['jawaban'] : [];
                                    @endphp
                                    <p class="-mt-1 mb-2 text-[13px] text-mw-navy/55">Boleh memilih lebih dari satu.</p>
                                    <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                                        @foreach($item['opsi'] as $elem)
                                            <label for="opsi_{{$item['id_kuestioner']."_".$loop->iteration}}" class="choice-pill">
                                                <input id="opsi_{{$item['id_kuestioner']."_".$loop->iteration}}" type="checkbox" value="{{$elem}}" name="opsi_{{$item['id_kuestioner']}}" class="rounded text-mw-blue" {{ isset($jawaban_checkbox) && in_array($elem,$jawaban_checkbox) ? 'checked' : '' }}>
                                                <span class="text-sm">{{$elem}}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @break
                                @default
                            @endswitch
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
        </ol>
        <div class="admin-actions mt-6 border-t border-mw-navy/8 pt-5">
            <button type="button" class="admin-btn" id="simpan_interview" data-sekolah="{{ $sekolah->uuid }}" data-siswa="{{ $siswa->uuid }}"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan Jawaban Interview</button>
            <a href="{{ route('spmb.interview.show', $sekolah->uuid) }}" class="admin-btn-ghost">Batal</a>
        </div>
    </div>
    <script type="module">
        $('#simpan_interview').on('click', function() {
            let siswa_uuid = $(this).data('siswa');
            let sekolah_uuid = $(this).data('sekolah');
            var jawabanArray = [];
            let error = 0;
            $('[data-id]').each(function() {
                let id_kuestioner = $(this).data('id');
                let jawaban = null;

                if ($(this).find('input[type="text"]').length) {
                    jawaban = $(this).find('input[type="text"]').val();
                } else if ($(this).find('textarea').length) {
                    jawaban = $(this).find('textarea').val();
                } else if ($(this).find('input[type="radio"]').length) {
                    jawaban = $(this).find('input[type="radio"]:checked').val() || null;
                } else if ($(this).find('input[type="checkbox"]').length) {
                    jawaban = [];
                    $(this).find('input[type="checkbox"]:checked').each(function() {
                        jawaban.push($(this).val());
                    });
                }

                if(jawaban == "" || jawaban == null || (Array.isArray(jawaban) && jawaban.length === 0)) {
                    error++;
                } else {
                    jawabanArray.push({
                        id_kuestioner: id_kuestioner,
                        jawaban: jawaban
                    });
                }
            });

            if(error > 0) {
                oAlert('red','Peringatan','Semua pertanyaan harus diisi!');
                return false;
            }
            loading();
            console.log(jawabanArray);

            var url =  "{{ route('spmb.interview.update',':id') }}";
            url = url.replace(':id',siswa_uuid);
            $.ajax({
                type: "POST",
                url : url,
                data : {
                    jawabanArray: jawabanArray
                },
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success : function(data) {
                    if(data.success == true) {
                        removeLoading();
                        var url2 = "{{ route('spmb.interview.show',':id2') }}";
                        url2 = url2.replace(':id2',sekolah_uuid);
                        console.log(url2);
                        cAlert('green','Sukses',data.message,false,url2);
                    }
                },
                error: function(error) {
                    console.log(error.responseText.message);
                }
            });
        });
    </script>
@endsection
