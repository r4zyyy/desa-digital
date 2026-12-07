@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold">Permohonan Saya</h1>
    <a href="{{ route('permohonan.create') }}" class="bg-green-800 text-white rounded px-4 py-2">Buat</a>
</div>

<form method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nomor atau keperluan" class="bg-white border rounded p-2 flex-1">
    <select name="status" class="bg-white border rounded p-2">
        <option value="">Semua status</option>
        @foreach (['draft', 'diajukan', 'perlu_revisi', 'disetujui', 'ditolak'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
        @endforeach
    </select>
    <select name="layanan" class="bg-white border rounded p-2">
        <option value="">Semua layanan</option>
        @foreach ($layananList as $l)
            <option value="{{ $l->id }}" @selected((string) request('layanan') === (string) $l->id)>{{ $l->nama }}</option>
        @endforeach
    </select>
    <button class="border bg-white rounded px-4 py-2">Cari</button>
</form>

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="p-3">Nomor</th>
                <th class="p-3">Layanan</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                <tr class="border-b">
                    <td class="p-3">{{ $item->nomor }}</td>
                    <td class="p-3">{{ $item->layanan->nama }}</td>
                    <td class="p-3">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    <td class="p-3">
                        <a href="{{ route('permohonan.show', $item) }}" class="text-blue-700 underline">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-3">Belum ada permohonan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $daftar->links() }}</div>
@endsection