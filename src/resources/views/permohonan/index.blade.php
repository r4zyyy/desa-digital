@extends('layouts.app')

@section('content')
<div class="mb-5 flex items-center justify-between gap-2 border-b border-slate-200 pb-4">
    <div>
        <h1 class="text-xl font-bold text-emerald-900">Permohonan Saya</h1>
        <p class="text-sm text-slate-500">Daftar permohonan surat yang pernah Anda ajukan.</p>
    </div>
    <a href="{{ route('permohonan.create') }}"
       class="rounded bg-emerald-800 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">+ Buat Permohonan</a>
</div>

<form method="GET" class="mb-5 flex flex-col gap-2 sm:flex-row">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nomor atau keperluan"
           class="flex-1 rounded border border-slate-300 bg-white p-2 text-sm focus:border-emerald-600 focus:outline-none">
    <select name="status" class="rounded border border-slate-300 bg-white p-2 text-sm">
        <option value="">Semua status</option>
        @foreach (['draft', 'diajukan', 'perlu_revisi', 'disetujui', 'ditolak'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
        @endforeach
    </select>
    <select name="layanan" class="rounded border border-slate-300 bg-white p-2 text-sm">
        <option value="">Semua layanan</option>
        @foreach ($layananList as $l)
            <option value="{{ $l->id }}" @selected((string) request('layanan') === (string) $l->id)>{{ $l->nama }}</option>
        @endforeach
    </select>
    <button class="rounded bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-600">Cari</button>
</form>

<div class="overflow-x-auto rounded border border-slate-200">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
            <tr>
                <th class="p-3">Nomor</th>
                <th class="p-3">Layanan</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($daftar as $item)
                <tr class="hover:bg-slate-50">
                    <td class="p-3 font-mono text-xs">{{ $item->nomor }}</td>
                    <td class="p-3">{{ $item->layanan->nama }}</td>
                    <td class="p-3"><x-status-badge :status="$item->status" /></td>
                    <td class="p-3">
                        <a href="{{ route('permohonan.show', $item) }}" class="font-medium text-emerald-800 hover:underline">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-8 text-center text-slate-500">Belum ada permohonan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
