@extends('layouts.app')

@section('content')
<a href="{{ route('petugas.layanan.index') }}" class="underline">&larr; Kembali ke layanan</a>

<div class="flex justify-between items-center my-4 gap-2">
    <h1 class="text-2xl font-bold">Persyaratan: {{ $layanan->nama }}</h1>
    <a href="{{ route('petugas.layanan.persyaratan.create', $layanan) }}" class="bg-green-800 text-white rounded px-4 py-2">Tambah</a>
</div>

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="p-3">Nama</th>
                <th class="p-3">Sifat</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
                <tr class="border-b">
                    <td class="p-3">{{ $item->nama }}</td>
                    <td class="p-3">{{ $item->wajib ? 'Wajib' : 'Opsional' }}</td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('petugas.persyaratan.edit', $item) }}" class="text-blue-700 underline">Ubah</a>
                        <form method="POST" action="{{ route('petugas.persyaratan.destroy', $item) }}"
                              onsubmit="return confirm('Hapus persyaratan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-700 underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-3">Belum ada persyaratan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection