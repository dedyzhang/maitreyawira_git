@extends('layouts.main')

@section('container')
    <div class="admin-card">
        <h1 class="admin-title">Informasi SPMB {{$sekolah->kode}}</h1>
        <p class="admin-subtitle">Masukkan Informasi SPMB yang lengkap untuk ditampilkan dihalaman depan website Sekolah</p>
    </div>
    @if(session('success'))
        <div class="mt-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
            <span class="material-icons-round !text-[20px] text-emerald-500" aria-hidden="true">check_circle</span>
            <p><span class="font-bold">Sukses!</span> {!! session('success') !!}</p>
        </div>
    @endif
    <div class="admin-card mt-5">
        <form action="{{ route('spmb.informasi.store',$sekolah->uuid) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="textarea-tinymce" @class(['spmb-label', 'is-error' => $errors->has('isi')])>Informasi SPMB</label>
                <textarea id="textarea-tinymce" name="isi" rows="30">{{old('isi',$isi)}}</textarea>
                @error('isi')
                    <p class="spmb-error"><span class="font-semibold">Perhatian!</span> {{ $message }}</p>
                @enderror
            </div>
            <div class="admin-actions mt-5 border-t border-mw-navy/8 pt-5">
                <button type="submit" class="admin-btn"><span class="material-icons-round !text-[18px]" aria-hidden="true">save</span>Simpan Informasi</button>
                <a href="{{ route('home.spmb.sekolah', strtolower($sekolah->kode)) }}" target="_blank" rel="noopener" class="admin-btn-ghost"><span class="material-icons-round !text-[18px]" aria-hidden="true">open_in_new</span>Lihat di Website</a>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        var urlUpload = "route('spmb.informasi.upload',':id')";
        urlUpload = urlUpload.replace(':id','{{ $sekolah->uuid }}');
        tinymce.init({
            selector: "#textarea-tinymce",
            theme: 'silver',
            plugins: 'fullscreen, link, image, table, code, lists, emoticons, advlist, charmap, searchreplace, codesample',
            toolbar: [
            'undo redo | forecolor backcolor | formatting | align | outdent indent lineheight |  numlist bullist | blockquote | link | image | table | code | template | symbol | searchreplace | fullscreen ',
            'sizeselect | styles fontfamily | fontsize'
            ],
            content_style: "body {line-height: 2}",
            setup: function (editor) {
                editor.on('init', function () {
                // Example: Wrap the entire content in a div on initialization
                let content = editor.getContent();
                editor.setContent('<div class="initial-wrapper">' + content + '</div>');
                });
            },
        });
    </script>
@endsection