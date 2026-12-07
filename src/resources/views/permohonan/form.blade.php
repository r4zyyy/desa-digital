@extends('layouts.app')

@section('content')
<form method="POST"
      action="{{ $permohonan->exists ? route('permohonan.update', $permohonan) : route('permohonan.store') }}"
      class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    @if ($permohonan->exists)
        @method('PUT')
    @endif

    <h1 class="text-xl font-bold">{{ $permohonan->exists ? 'Ubah' : 'Buat' }} Permohonan</h1>

    @foreach ($errors->all() as $error)
        <p class="text-red-600">{{ $error }}</p>
    @endforeach

    @if ($permohonan->exists)
        <p>Layanan: <strong>{{ $permohonan->layanan->nama }}</strong></p>
    @else
        <label class="block">Jenis layanan
            <select name="jenis_layanan_id" required class="w-full border rounded p-2">
                <option value="">Pilih layanan</option>
                @foreach ($layananList as $l)
                    <option value="{{ $l->id }}" @selected((string) old('jenis_layanan_id') === (string) $l->id)>{{ $l->nama }}</option>
                @endforeach
            </select>
        </label>
    @endif

    <label class="block">Keperluan
        <textarea name="keperluan" required maxlength="500" class="w-full border rounded p-2">{{ old('keperluan', $permohonan->keperluan) }}</textarea>
    </label>

    <button class="bg-green-800 text-white rounded px-4 py-2">Simpan</button>
    <a href="{{ route('permohonan.index') }}" class="underline ml-3">Batal</a>
</form>
@endsection