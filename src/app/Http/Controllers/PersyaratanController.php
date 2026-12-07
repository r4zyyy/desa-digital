<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\JenisLayanan;
use App\Models\Persyaratan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersyaratanController extends Controller
{
    public function index(JenisLayanan $layanan)
    {
        $daftar = $layanan->persyaratan()->orderBy('nama')->get();

        return view('petugas.persyaratan.index', compact('layanan', 'daftar'));
    }

    public function create(JenisLayanan $layanan)
    {
        return view('petugas.persyaratan.form', [
            'layanan' => $layanan,
            'persyaratan' => new Persyaratan(),
        ]);
    }

    public function store(Request $request, JenisLayanan $layanan)
    {
        $layanan->persyaratan()->create($this->validasi($request, $layanan->id));

        return redirect()->route('petugas.layanan.persyaratan.index', $layanan)
            ->with('ok', 'Persyaratan ditambahkan.');
    }

    public function edit(Persyaratan $persyaratan)
    {
        return view('petugas.persyaratan.form', [
            'layanan' => $persyaratan->layanan,
            'persyaratan' => $persyaratan,
        ]);
    }

    public function update(Request $request, Persyaratan $persyaratan)
    {
        $persyaratan->update($this->validasi($request, $persyaratan->jenis_layanan_id, $persyaratan));

        return redirect()->route('petugas.layanan.persyaratan.index', $persyaratan->jenis_layanan_id)
            ->with('ok', 'Persyaratan diperbarui.');
    }

    public function destroy(Persyaratan $persyaratan)
    {
        if (Berkas::where('persyaratan_id', $persyaratan->id)->exists()) {
            return back()->with('gagal', 'Persyaratan sudah dipakai pada berkas warga.');
        }

        $persyaratan->delete();

        return back()->with('ok', 'Persyaratan dihapus.');
    }

    private function validasi(Request $request, int $layananId, ?Persyaratan $persyaratan = null): array
    {
        return $request->validate([
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('persyaratan', 'nama')
                    ->where('jenis_layanan_id', $layananId)
                    ->ignore($persyaratan),
            ],
            'wajib' => ['required', 'boolean'],
        ]);
    }
}