@extends('layouts.app')

@section('content')
<form method="POST"
      action="{{ $persyaratan->exists
            ? route('petugas.persyaratan.update', $persyaratan)
            : route('petugas.layanan.persyaratan.store', $layanan) }}"
      class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    @if ($persyaratan->exists)
        @method('PUT')
    @endif

    <h1 class="text-xl font-bold">{{ $persyaratan->exists ? 'Ubah' : 'Tambah' }} Persyaratan</h1>
    <p>Layanan: {{ $layanan->nama }}</p>

    @foreach ($errors->all() as $error)
        <p class="text-red-600">{{ $error }}</p>
    @endforeach

    <label class="block">Nama persyaratan
        <input name="nama" value="{{ old('nama', $persyaratan->nama) }}" required maxlength="100" class="w-full border rounded p-2">
    </label>

    <label class="block">Sifat
        <select name="wajib" class="w-full border rounded p-2">
            <option value="1">Wajib</option>
            <option value="0" @selected((string) old('wajib', (int) ($persyaratan->wajib ?? 1)) === '0')>Opsional</option>
        </select>
    </label>

    <button class="bg-green-800 text-white rounded px-4 py-2">Simpan</button>
    <a href="{{ route('petugas.layanan.persyaratan.index', $layanan) }}" class="underline ml-3">Batal</a>
</form>
@endsection