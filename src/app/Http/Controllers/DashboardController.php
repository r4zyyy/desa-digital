<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Permohonan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'petugas') {
            return view('dashboard', [
                'perStatus' => Permohonan::where('status', '!=', 'draft')
                    ->selectRaw('status, count(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status'),
                'layananAktif' => JenisLayanan::where('aktif', true)->count(),
                'terbaru' => Permohonan::with('user', 'layanan')
                    ->where('status', 'diajukan')
                    ->latest()
                    ->limit(5)
                    ->get(),
            ]);
        }

        return view('dashboard', [
            'perStatus' => $user->permohonan()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'layananAktif' => null,
            'terbaru' => $user->permohonan()->with('layanan')->latest()->limit(5)->get(),
        ]);
    }
}