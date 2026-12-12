@extends('layouts.app')

@section('content')
@php
    $petugas = auth()->user()->role === 'petugas';
    $daftarStatus = $petugas
        ? ['diajukan', 'perlu_revisi', 'disetujui', 'ditolak']
        : ['draft', 'diajukan', 'perlu_revisi', 'disetujui', 'ditolak'];
    $warnaKartu = [
        'draft' => 'border-slate-400 text-slate-700',
        'diajukan' => 'border-blue-500 text-blue-800',
        'perlu_revisi' => 'border-amber-500 text-amber-800',
        'disetujui' => 'border-emerald-600 text-emerald-800',
        'ditolak' => 'border-red-500 text-red-800',
    ];
@endphp

<div class="mb-6 border-b border-slate-200 pb-4">
    <h1 class="text-xl font-bold text-emerald-900">Dashboard</h1>
    <p class="text-sm text-slate-500">
        Selamat datang, <span class="font-medium text-slate-700">{{ auth()->user()->name }}</span>
        ({{ $petugas ? 'Petugas Desa' : 'Warga' }}).
    </p>
</div>

{{-- Ringkasan --}}
<div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
    @foreach ($daftarStatus as $s)
        <div class="rounded border border-slate-200 border-l-4 bg-white p-4 {{ $warnaKartu[$s] }}">
            <div class="text-3xl font-bold">{{ $perStatus[$s] ?? 0 }}</div>
            <div class="mt-1 text-xs uppercase tracking-wider text-slate-500">{{ ucfirst(str_replace('_', ' ', $s)) }}</div>
        </div>
    @endforeach

    @if ($petugas)
        <div class="rounded border border-slate-200 border-l-4 border-emerald-900 bg-white p-4 text-emerald-900">
            <div class="text-3xl font-bold">{{ $layananAktif }}</div>
            <div class="mt-1 text-xs uppercase tracking-wider text-slate-500">Layanan aktif</div>
        </div>
    @endif
</div>

{{-- Aksi cepat --}}
<div class="mb-6 flex flex-wrap gap-2">
    @if ($petugas)
        <a href="{{ route('petugas.permohonan.index') }}" class="rounded bg-emerald-800 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Verifikasi Permohonan</a>
        <a href="{{ route('petugas.layanan.index') }}" class="rounded border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Kelola Jenis Layanan</a>
    @else
        <a href="{{ route('permohonan.create') }}" class="rounded bg-emerald-800 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">+ Buat Permohonan</a>
        <a href="{{ route('permohonan.index') }}" class="rounded border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Lihat Semua Permohonan</a>
    @endif
</div>

{{-- Terbaru --}}
<h2 class="mb-2 text-sm font-semibold uppercase tracking-wider text-slate-600">
    {{ $petugas ? 'Menunggu verifikasi (terbaru)' : 'Permohonan terbaru' }}
</h2>
<div class="overflow-x-auto rounded border border-slate-200">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
            <tr>
                <th class="p-3">Nomor</th>
                @if ($petugas)<th class="p-3">Pemohon</th>@endif
                <th class="p-3">Layanan</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($terbaru as $item)
                <tr class="hover:bg-slate-50">
                    <td class="p-3 font-mono text-xs">{{ $item->nomor }}</td>
                    @if ($petugas)<td class="p-3">{{ $item->user->name }}</td>@endif
                    <td class="p-3">{{ $item->layanan->nama }}</td>
                    <td class="p-3"><x-status-badge :status="$item->status" /></td>
                    <td class="p-3">
                        <a href="{{ route('permohonan.show', $item) }}" class="font-medium text-emerald-800 hover:underline">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $petugas ? 5 : 4 }}" class="p-8 text-center text-slate-500">
                        {{ $petugas ? 'Tidak ada permohonan yang menunggu verifikasi.' : 'Belum ada permohonan.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection