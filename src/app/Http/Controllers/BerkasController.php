<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BerkasController extends Controller
{
    public function store(Request $request, Permohonan $permohonan)
    {
        Gate::authorize('update', $permohonan);

        $request->validate([
            'persyaratan_id' => [
                'required',
                Rule::exists('persyaratan', 'id')->where('jenis_layanan_id', $permohonan->jenis_layanan_id),
            ],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $persyaratanId = $request->integer('persyaratan_id');
        $lama = $permohonan->berkas()->where('persyaratan_id', $persyaratanId)->first();
        $pathLama = $lama?->path;

        $file = $request->file('file');
        $path = $file->store("berkas/{$permohonan->id}", 'local');

        $permohonan->berkas()->updateOrCreate(
            ['persyaratan_id' => $persyaratanId],
            [
                'path' => $path,
                'nama_asli' => Str::limit($file->getClientOriginalName(), 150, ''),
                'status' => 'menunggu',
                'catatan' => null,
            ],
        );

        if ($pathLama) {
            Storage::disk('local')->delete($pathLama);
        }

        return back()->with('ok', 'Berkas diunggah.');
    }

        public function show(Berkas $berkas)
    {
        Gate::authorize('view', $berkas->permohonan);

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->download($berkas->path, $berkas->nama_asli);
    }
}