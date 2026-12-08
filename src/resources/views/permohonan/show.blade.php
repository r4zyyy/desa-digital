@extends('layouts.app')

@section('content')
<a href="{{ auth()->user()->role === 'warga' ? route('permohonan.index') : route('petugas.permohonan.index') }}" class="underline">&larr; Kembali</a>

@php($berkasMap = $permohonan->berkas->keyBy('persyaratan_id'))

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

<div class="bg-white p-6 rounded shadow mt-4 space-y-4">
    <h2 class="text-lg font-bold">Persyaratan dan berkas</h2>

    @foreach ($errors->all() as $error)
        <p class="text-red-600">{{ $error }}</p>
    @endforeach

    @foreach ($permohonan->layanan->persyaratan as $syarat)
        @php($berkas = $berkasMap->get($syarat->id))
        <div class="border rounded p-4 space-y-2">
            <p class="font-semibold">
                {{ $syarat->nama }}
                <span class="text-sm font-normal">({{ $syarat->wajib ? 'Wajib' : 'Opsional' }})</span>
            </p>

            @if ($berkas)
                <p>
                    <a href="{{ route('berkas.show', $berkas) }}" class="text-blue-700 underline">{{ $berkas->nama_asli }}</a>
                    &mdash; {{ ucfirst(str_replace('_', ' ', $berkas->status)) }}
                </p>
                @if ($berkas->catatan)
                    <p class="text-red-700">Catatan: {{ $berkas->catatan }}</p>
                @endif
            @else
                <p class="text-gray-600">Belum ada berkas.</p>
            @endif

            @can('update', $permohonan)
                <form method="POST" action="{{ route('berkas.store', $permohonan) }}" enctype="multipart/form-data"
                      class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="hidden" name="persyaratan_id" value="{{ $syarat->id }}">
                    <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" class="border rounded p-2 flex-1">
                    <button class="border bg-white rounded px-4 py-2">{{ $berkas ? 'Ganti' : 'Unggah' }}</button>
                </form>
            @endcan
        </div>
    @endforeach

    @can('update', $permohonan)
        <form method="POST" action="{{ route('permohonan.ajukan', $permohonan) }}"
              onsubmit="return confirm('Ajukan permohonan ini?')">
            @csrf
            <button class="bg-green-800 text-white rounded px-4 py-2">Ajukan</button>
        </form>
    @endcan
</div>
@can('verify', $permohonan)
<div class="bg-white p-6 rounded shadow mt-4">
    <h2 class="text-lg font-bold mb-3">Verifikasi</h2>

    <form method="POST" action="{{ route('petugas.verifikasi', $permohonan) }}" class="space-y-4">
        @csrf

        @foreach ($permohonan->berkas as $b)
            <div class="border rounded p-3 space-y-2">
                <p class="font-semibold">{{ $b->persyaratan->nama }}</p>
                <select name="berkas[{{ $b->id }}][status]" required class="border rounded p-2 w-full">
                    @php($pilih = old("berkas.{$b->id}.status", in_array($b->status, ['valid', 'tidak_valid']) ? $b->status : ''))
                    <option value="">Pilih hasil pemeriksaan</option>
                    <option value="valid" @selected($pilih === 'valid')>Valid</option>
                    <option value="tidak_valid" @selected($pilih === 'tidak_valid')>Tidak valid</option>
                </select>
                <input name="berkas[{{ $b->id }}][catatan]" maxlength="500"
                       value="{{ old("berkas.{$b->id}.catatan", $b->catatan) }}"
                       placeholder="Catatan berkas (opsional)" class="border rounded p-2 w-full">
            </div>
        @endforeach

        <label class="block">Keputusan
            <select name="keputusan" required class="w-full border rounded p-2">
                <option value="">Pilih keputusan</option>
                <option value="disetujui" @selected(old('keputusan') === 'disetujui')>Disetujui</option>
                <option value="perlu_revisi" @selected(old('keputusan') === 'perlu_revisi')>Perlu revisi</option>
                <option value="ditolak" @selected(old('keputusan') === 'ditolak')>Ditolak</option>
            </select>
        </label>

        <label class="block">Catatan umum (wajib jika tidak disetujui)
            <textarea name="catatan" maxlength="1000" class="w-full border rounded p-2">{{ old('catatan') }}</textarea>
        </label>

        <button class="bg-green-800 text-white rounded px-4 py-2">Simpan keputusan</button>
    </form>
</div>
@endcan
@can('download', $permohonan)
    <div class="mt-4">
        <a href="{{ route('surat.pdf', $permohonan) }}" class="inline-block bg-green-800 text-white rounded px-4 py-2">Unduh surat PDF (simulasi)</a>
    </div>
@endcan
@can('verify', $permohonan)
<div class="bg-white p-6 rounded shadow mt-4">
    <h2 class="text-lg font-bold mb-3">Verifikasi</h2>

    <form method="POST" action="{{ route('petugas.verifikasi', $permohonan) }}" class="space-y-4">
        @csrf

        @foreach ($permohonan->berkas as $b)
            <div class="border rounded p-3 space-y-2">
                <p class="font-semibold">{{ $b->persyaratan->nama }}</p>
                <select name="berkas[{{ $b->id }}][status]" required class="border rounded p-2 w-full">
                    @php($pilih = old("berkas.{$b->id}.status", in_array($b->status, ['valid', 'tidak_valid']) ? $b->status : ''))
                    <option value="">Pilih hasil pemeriksaan</option>
                    <option value="valid" @selected($pilih === 'valid')>Valid</option>
                    <option value="tidak_valid" @selected($pilih === 'tidak_valid')>Tidak valid</option>
                </select>
                <input name="berkas[{{ $b->id }}][catatan]" maxlength="500"
                       value="{{ old("berkas.{$b->id}.catatan", $b->catatan) }}"
                       placeholder="Catatan berkas (opsional)" class="border rounded p-2 w-full">
            </div>
        @endforeach

        <label class="block">Keputusan
            <select name="keputusan" required class="w-full border rounded p-2">
                <option value="">Pilih keputusan</option>
                <option value="disetujui" @selected(old('keputusan') === 'disetujui')>Disetujui</option>
                <option value="perlu_revisi" @selected(old('keputusan') === 'perlu_revisi')>Perlu revisi</option>
                <option value="ditolak" @selected(old('keputusan') === 'ditolak')>Ditolak</option>
            </select>
        </label>

        <label class="block">Catatan umum (wajib jika tidak disetujui)
            <textarea name="catatan" maxlength="1000" class="w-full border rounded p-2">{{ old('catatan') }}</textarea>
        </label>

        <button class="bg-green-800 text-white rounded px-4 py-2">Simpan keputusan</button>
    </form>
</div>
@endcan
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