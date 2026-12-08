<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class SuratController extends Controller
{
    public function download(Permohonan $permohonan)
    {
        Gate::authorize('download', $permohonan);

        $permohonan->load('user', 'layanan');

        $disetujui = $permohonan->riwayat()
            ->where('status', 'disetujui')
            ->latest('id')
            ->first();

        return Pdf::loadView('pdf.surat', [
            'p' => $permohonan,
            'tanggal' => $disetujui?->created_at,
        ])->setPaper('a4')->download("simulasi-{$permohonan->nomor}.pdf");
    }
}