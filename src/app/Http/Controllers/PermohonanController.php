<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PermohonanController extends Controller
{
    public function index(Request $request)
    {
        $daftar = $request->user()->permohonan()
            ->with('layanan')
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = '%'.$request->input('q').'%';
                $query->where(function ($sub) use ($kata) {
                    $sub->where('nomor', 'like', $kata)->orWhere('keperluan', 'like', $kata);
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('layanan'), fn ($query) => $query->where('jenis_layanan_id', $request->input('layanan')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('permohonan.index', [
            'daftar' => $daftar,
            'layananList' => JenisLayanan::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('permohonan.form', [
            'permohonan' => new Permohonan(),
            'layananList' => JenisLayanan::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_layanan_id' => ['required', Rule::exists('jenis_layanan', 'id')->where('aktif', 1)],
            'keperluan' => ['required', 'string', 'max:500'],
        ]);

        $permohonan = DB::transaction(function () use ($request, $data) {
            $p = new Permohonan($data);
            $p->nomor = 'SIM-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
            $p->status = 'draft';
            $request->user()->permohonan()->save($p);
            $p->riwayat()->create(['user_id' => $request->user()->id, 'status' => 'draft']);

            return $p;
        });

        return redirect()->route('permohonan.show', $permohonan)->with('ok', 'Permohonan dibuat sebagai draft.');
    }

    public function show(Permohonan $permohonan)
    {
        Gate::authorize('view', $permohonan);

        $permohonan->load('layanan.persyaratan', 'berkas', 'riwayat.user');

        return view('permohonan.show', compact('permohonan'));
    }

    public function edit(Permohonan $permohonan)
    {
        Gate::authorize('update', $permohonan);

        return view('permohonan.form', [
            'permohonan' => $permohonan->load('layanan'),
            'layananList' => collect(),
        ]);
    }

    public function update(Request $request, Permohonan $permohonan)
    {
        Gate::authorize('update', $permohonan);

        $data = $request->validate(['keperluan' => ['required', 'string', 'max:500']]);
        $permohonan->update($data);

        return redirect()->route('permohonan.show', $permohonan)->with('ok', 'Permohonan diperbarui.');
    }

    public function destroy(Permohonan $permohonan)
    {
        Gate::authorize('delete', $permohonan);

        $permohonan->delete();

        return redirect()->route('permohonan.index')->with('ok', 'Draft dihapus.');
    }
        public function ajukan(Request $request, Permohonan $permohonan)
    {
        Gate::authorize('update', $permohonan);

        $wajib = $permohonan->layanan->persyaratan()->where('wajib', true)->pluck('id');
        $siap = $permohonan->berkas()->where('status', '!=', 'tidak_valid')->pluck('persyaratan_id');

        if ($wajib->diff($siap)->isNotEmpty()) {
            return back()->withErrors(['berkas' => 'Lengkapi atau ganti berkas wajib terlebih dahulu.']);
        }

        DB::transaction(function () use ($request, $permohonan) {
            $permohonan->forceFill(['status' => 'diajukan'])->save();
            $permohonan->riwayat()->create([
                'user_id' => $request->user()->id,
                'status' => 'diajukan',
            ]);
        });

        return redirect()->route('permohonan.show', $permohonan)->with('ok', 'Permohonan diajukan.');
    }
}