@extends('layouts.app')

@section('content')
<a href="{{ auth()->user()->role === 'warga' ? route('permohonan.index') : route('dashboard') }}" class="underline">&larr; Kembali</a>

<div class="bg-white p-6 rounded shadow mt-4 space-y-3">
    <h1 class="text-2xl font-bold">{{ $permohonan->nomor }}</h1>
    <p>Layanan: <strong>{{ $permohonan->layanan->nama }}</strong></p>
    <p>Status: <strong>{{ ucfirst(str_replace('_', ' ', $permohonan->status)) }}</strong></p>
    <p>Keperluan: {{ $permohonan->keperluan }}</p>

    <div class="flex gap-4 items-center pt-2">
        @can('update', $permohonan)
            <a href="{{ route('permohonan.edit', $permohonan) }}" class="text-blue-700 underline">Ubah</a>
        @endcan
        @can('delete', $permohonan)
            <form method="POST" action="{{ route('permohonan.destroy', $permohonan) }}"
                  onsubmit="return confirm('Hapus draft ini?')">
                @csrf
                @method('DELETE')
                <button class="text-red-700 underline">Hapus</button>
            </form>
        @endcan
    </div>
</div>

<div class="bg-white p-6 rounded shadow mt-4">
    <h2 class="text-lg font-bold mb-2">Riwayat status</h2>
    <ul class="space-y-1">
        @foreach ($permohonan->riwayat as $r)
            <li>
                {{ $r->created_at->format('d-m-Y H:i') }}:
                {{ ucfirst(str_replace('_', ' ', $r->status)) }}
                @if ($r->catatan) &mdash; {{ $r->catatan }} @endif
            </li>
        @endforeach
    </ul>
</div>
@endsection