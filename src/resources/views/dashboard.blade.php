@extends('layouts.app')

@section('content')
@php($petugas = auth()->user()->role === 'petugas')
@php($daftarStatus = $petugas ? ['diajukan', 'perlu_revisi', 'disetujui', 'ditolak'] : ['draft', 'diajukan', 'perlu_revisi', 'disetujui', 'ditolak'])

<h1 class="text-2xl font-bold">Dashboard</h1>
<p>Halo, {{ auth()->user()->name }}. Peranmu: <strong>{{ auth()->user()->role }}</strong>.</p>

<div class="mt-4 flex flex-wrap gap-4">
    @if ($petugas)
        <a href="{{ route('petugas.layanan.index') }}" class="text-blue-700 underline">Kelola Jenis Layanan</a>
        <a href="{{ route('petugas.permohonan.index') }}" class="text-blue-700 underline">Verifikasi Permohonan</a>
    @else
        <a href="{{ route('permohonan.index') }}" class="text-blue-700 underline">Permohonan Saya</a>
        <a href="{{ route('permohonan.create') }}" class="text-blue-700 underline">Buat Permohonan</a>
    @endif
</div>

<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">
    @foreach ($daftarStatus as $s)
        <div class="bg-white rounded shadow p-4">
            <p class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $s)) }}</p>
            <p class="text-3xl font-bold">{{ $perStatus[$s] ?? 0 }}</p>
        </div>
    @endforeach

    @if ($petugas)
        <div class="bg-white rounded shadow p-4">
            <p class="text-sm text-gray-600">Layanan aktif</p>
            <p class="text-3xl font-bold">{{ $layananAktif }}</p>
        </div>
    @endif
</div>

<h2 class="text-lg font-bold mt-8 mb-2">{{ $petugas ? 'Menunggu verifikasi' : 'Permohonan terbaru' }}</h2>
<div class="overflow-x-auto bg-white rounded shadow">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="p-3">Nomor</th>
                @if ($petugas)<th class="p-3">Warga</th>@endif
                <th class="p-3">Layanan</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($terbaru as $item)
                <tr class="border-b">
                    <td class="p-3">{{ $item->nomor }}</td>
                    @if ($petugas)<td class="p-3">{{ $item->user->name }}</td>@endif
                    <td class="p-3">{{ $item->layanan->nama }}</td>
                    <td class="p-3">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    <td class="p-3"><a href="{{ route('permohonan.show', $item) }}" class="text-blue-700 underline">{{ $petugas ? 'Periksa' : 'Lihat' }}</a></td>
                </tr>
            @empty
                <tr><td colspan="{{ $petugas ? 5 : 4 }}" class="p-3">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection