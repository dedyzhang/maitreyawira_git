<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\Sekolah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    /**
     * Superadmin melihat semua lowongan; admin hanya lowongan unit sekolahnya sendiri.
     * Unit diambil dari akun yang login, bukan dari isian form.
     */
    private function lowonganUser(): Builder
    {
        $user = Auth::user();
        $query = Lowongan::query();
        if ($user->access !== 'superadmin') {
            // Admin wajib terhubung ke satu unit sekolah
            abort_if(empty($user->tingkat), 403, 'Akun admin belum terhubung ke unit sekolah.');
            $query->where('id_sekolah', $user->tingkat);
        }
        return $query;
    }

    private function validasi(Request $request): array
    {
        $aturan = [
            'posisi' => 'required|string|max:150',
            'jenis' => ['nullable', Rule::in(Lowongan::JENIS)],
            'deskripsi' => 'required|string',
            'cara_melamar' => 'nullable|string|max:2000',
            'batas_lamaran' => 'nullable|date',
            'status' => ['required', Rule::in(array_keys(Lowongan::STATUS))],
        ];
        if (Auth::user()->access === 'superadmin') {
            $aturan['id_sekolah'] = 'nullable|exists:sekolah,uuid';
        }

        return $request->validate($aturan, [
            'posisi.required' => 'Posisi Wajib Diisi',
            'posisi.max' => 'Posisi Maksimal 150 Karakter',
            'jenis.in' => 'Jenis Pekerjaan Tidak Valid',
            'deskripsi.required' => 'Deskripsi Lowongan Wajib Diisi',
            'cara_melamar.max' => 'Cara Melamar Maksimal 2000 Karakter',
            'batas_lamaran.date' => 'Batas Lamaran Harus Berupa Tanggal',
            'status.required' => 'Status Wajib Dipilih',
            'status.in' => 'Status Tidak Valid',
            'id_sekolah.exists' => 'Unit Sekolah Tidak Ditemukan',
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lowongan = $this->lowonganUser()->with('sekolah')->latest()->get();
        return view('lowongan.index', compact('lowongan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sekolah = Sekolah::all();
        $user = Auth::user();
        return view('lowongan.create', compact('sekolah', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        abort_if($user->access !== 'superadmin' && empty($user->tingkat), 403, 'Akun admin belum terhubung ke unit sekolah.');
        $data = $this->validasi($request);
        $data['id_sekolah'] = $user->access === 'superadmin' ? ($data['id_sekolah'] ?? null) : $user->tingkat;
        $data['author'] = $user->name;

        Lowongan::create($data);

        return redirect()->route('lowongan.index')->with(['success' => 'Lowongan Berhasil Ditambah']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $uuid)
    {
        $lowongan = $this->lowonganUser()->findOrFail($uuid);
        $sekolah = Sekolah::all();
        $user = Auth::user();

        return view('lowongan.edit', compact('lowongan', 'sekolah', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $lowongan = $this->lowonganUser()->findOrFail($uuid);
        $data = $this->validasi($request);
        if (Auth::user()->access === 'superadmin') {
            $data['id_sekolah'] = $data['id_sekolah'] ?? null;
        } else {
            unset($data['id_sekolah']);
        }

        $lowongan->update($data);

        return redirect()->route('lowongan.index')->with(['success' => 'Lowongan Berhasil Diubah']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $lowongan = $this->lowonganUser()->findOrFail($uuid);
        $lowongan->delete();

        return response()->json(['success' => true]);
    }
}
