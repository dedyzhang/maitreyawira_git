<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Sekolah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    /**
     * Superadmin melihat semua berita; admin hanya berita unit sekolahnya sendiri.
     * Unit diambil dari akun yang login, bukan dari isian form.
     */
    private function beritaUser(): Builder
    {
        $user = Auth::user();
        $query = Berita::query();
        if ($user->access !== 'superadmin') {
            abort_if(empty($user->tingkat), 403, 'Akun admin belum terhubung ke unit sekolah.');
            $query->where('tingkat', $user->tingkat);
        }
        return $query;
    }

    /**
     * Hapus file gambar berita lama bila masih ada.
     */
    private function hapusGambar(?string $gambar): void
    {
        if (!$gambar) {
            return;
        }
        $path = storage_path('app/public/berita/') . basename($gambar);
        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berita = $this->beritaUser()->with('sekolah')->orderBy('tanggal', 'DESC')->get();
        return view('berita.index', compact('berita'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sekolah = Sekolah::all();
        $user = Auth::user();
        return view('berita.create', compact('sekolah', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $superadmin = $user->access === 'superadmin';
        abort_if(!$superadmin && empty($user->tingkat), 403, 'Akun admin belum terhubung ke unit sekolah.');

        $aturan = [
            'gambar' => 'required|max:2048|mimes:png,jpg',
            'judul' => 'required',
            'isi' => 'required',
        ];
        // Kolom Tingkat hanya dipilih superadmin; admin otomatis memakai unit akunnya
        if ($superadmin) {
            $aturan['tingkat'] = 'required|exists:sekolah,uuid';
        }
        $request->validate($aturan, [
            'judul.required' => 'Judul Wajib Diisi',
            'isi.required' => 'Isi Berita Wajib Diisi',
            'tingkat.required' => 'Kategori Tingkat Wajib Diisi',
            'tingkat.exists' => 'Kategori Tingkat Tidak Ditemukan',
            'gambar.required' => 'Gambar Wajib Diisi',
            'gambar.max' => 'Gambar Harus Dibawah 2 MB',
            'gambar.mimes' => 'Gambar Harus Berekstensi PNG dan JPG',
        ]);
        $file = $request->file('gambar');
        $filename = $file->hashName();
        $file->storeAs('berita', $filename);

        Berita::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tingkat' => $superadmin ? $request->tingkat : $user->tingkat,
            'tanggal' => date('Y-m-d H:i:s'),
            'gambar' => $filename,
            'author' => $user->name,
        ]);

        return redirect()->route('berita.index')->with(['success' => 'Berita Berhasil Ditambah']);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $uuid)
    {
        $berita = $this->beritaUser()->findOrFail($uuid);
        $tingkat = $berita->sekolah->nama ?? '-';

        return response()->json([
            'success' => true,
            'berita' => $berita,
            'tingkat' => $tingkat,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $uuid)
    {
        $berita = $this->beritaUser()->findOrFail($uuid);
        $sekolah = Sekolah::all();

        return view('berita.edit', compact('berita', 'sekolah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $uuid)
    {
        $berita = $this->beritaUser()->findOrFail($uuid);
        $request->validate(
            [
                'gambar' => 'max:2048|mimes:png,jpg',
                'judul' => 'required',
                'isi' => 'required',
            ],
            [
                'judul.required' => 'Judul Wajib Diisi',
                'isi.required' => 'Isi Berita Wajib Diisi',
                'gambar.max' => 'Gambar Harus Dibawah 2 MB',
                'gambar.mimes' => 'Gambar Harus Berekstensi PNG dan JPG',
            ]
        );
        if ($request->hasFile('gambar')) {
            $this->hapusGambar($berita->gambar);
            $file = $request->file('gambar');
            $filename = $file->hashName();
            $file->storeAs('berita', $filename);

            $berita->update([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'gambar' => $filename,
            ]);
        } else {
            $berita->update([
                'judul' => $request->judul,
                'isi' => $request->isi,
            ]);
        }
        return redirect()->route('berita.index')->with(['success' => 'Berita Berhasil Diubah']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $uuid)
    {
        $berita = $this->beritaUser()->findOrFail($uuid);
        $this->hapusGambar($berita->gambar);

        $berita->delete();
    }
}
