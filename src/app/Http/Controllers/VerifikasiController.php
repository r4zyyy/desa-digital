<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Permohonan::query()
            ->with('user', 'layanan')
            ->where('status', '!=', 'draft')
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = '%'.$request->input('q').'%';
                $query->where(function ($sub) use ($kata) {
                    $sub->where('nomor', 'like', $kata)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $kata));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('layanan'), fn ($query) => $query->where('jenis_layanan_id', $request->input('layanan')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.permohonan.index', [
            'daftar' => $daftar,
            'layananList' => JenisLayanan::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, Permohonan $permohonan)
    {
        $data = $request->validate([
            'keputusan' => ['required', 'in:disetujui,perlu_revisi,ditolak'],
            'catatan' => ['nullable', 'required_unless:keputusan,disetujui', 'string', 'max:1000'],
            'berkas' => ['array'],
            'berkas.*.status' => ['required', 'in:valid,tidak_valid'],
            'berkas.*.catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $permohonan, $data) {
            $p = Permohonan::lockForUpdate()->findOrFail($permohonan->id);

            Gate::authorize('verify', $p);

            foreach ($data['berkas'] ?? [] as $id => $item) {
                $p->berkas()->findOrFail($id)->update([
                    'status' => $item['status'],
                    'catatan' => $item['catatan'] ?? null,
                ]);
            }

            if ($data['keputusan'] === 'disetujui') {
                $wajib = $p->layanan->persyaratan()->where('wajib', true)->pluck('id');
                $valid = $p->berkas()->where('status', 'valid')->pluck('persyaratan_id');

                if ($wajib->diff($valid)->isNotEmpty() || $p->berkas()->where('status', '!=', 'valid')->exists()) {
                    throw ValidationException::withMessages([
                        'keputusan' => 'Tidak bisa disetujui: semua berkas harus valid dan berkas wajib harus lengkap.',
                    ]);
                }
            }

            $p->forceFill(['status' => $data['keputusan']])->save();
            $p->riwayat()->create([
                'user_id' => $request->user()->id,
                'status' => $data['keputusan'],
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('petugas.permohonan.index')->with('ok', 'Keputusan disimpan.');
    }
}