@extends('layouts.app')

@section('content')
@php($berkasMap = $permohonan->berkas->keyBy('persyaratan_id'))

<a href="{{ auth()->user()->role === 'warga' ? route('permohonan.index') : route('petugas.permohonan.index') }}"
   class="text-sm font-medium text-emerald-800 hover:underline">&larr; Kembali</a>

{{-- Ringkasan --}}
<div class="mt-4 rounded border border-slate-200 p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wider text-slate-500">Nomor permohonan</p>
            <h1 class="font-mono text-xl font-bold text-emerald-900">{{ $permohonan->nomor }}</h1>
        </div>
        <x-status-badge :status="$permohonan->status" />
    </div>

    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
        <div>
            <dt class="text-slate-500">Layanan</dt>
            <dd class="font-medium">{{ $permohonan->layanan->nama }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Keperluan</dt>
            <dd>{{ $permohonan->keperluan }}</dd>
        </div>
    </dl>

    <div class="mt-4 flex items-center gap-4 border-t border-slate-100 pt-3 text-sm">
        @can('update', $permohonan)
            <a href="{{ route('permohonan.edit', $permohonan) }}" class="font-medium text-emerald-800 hover:underline">Ubah</a>
        @endcan
        @can('delete', $permohonan)
            <form method="POST" action="{{ route('permohonan.destroy', $permohonan) }}"
                  onsubmit="return confirm('Hapus draft ini?')">
                @csrf
                @method('DELETE')
                <button class="font-medium text-red-700 hover:underline">Hapus</button>
            </form>
        @endcan
    </div>
</div>

{{-- Persyaratan dan berkas --}}
<div class="mt-5 rounded border border-slate-200 p-5">
    <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-slate-600">Persyaratan dan berkas</h2>

    @foreach ($errors->all() as $error)
        <p class="mb-2 rounded border-l-4 border-red-600 bg-red-50 px-3 py-2 text-sm text-red-800">{{ $error }}</p>
    @endforeach

    <div class="space-y-3">
        @foreach ($permohonan->layanan->persyaratan as $syarat)
            @php($berkas = $berkasMap->get($syarat->id))
            <div class="rounded border border-slate-200 p-4">
                <p class="font-semibold">
                    {{ $syarat->nama }}
                    <span class="ml-1 text-xs font-normal {{ $syarat->wajib ? 'text-red-700' : 'text-slate-500' }}">
                        ({{ $syarat->wajib ? 'Wajib' : 'Opsional' }})
                    </span>
                </p>

                @if ($berkas)
                    <p class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                        <a href="{{ route('berkas.show', $berkas) }}" class="font-medium text-emerald-800 hover:underline">{{ $berkas->nama_asli }}</a>
                        <x-status-badge :status="$berkas->status" />
                    </p>
                    @if ($berkas->catatan)
                        <p class="mt-2 rounded bg-amber-50 px-3 py-2 text-sm text-amber-900">Catatan: {{ $berkas->catatan }}</p>
                    @endif
                @else
                    <p class="mt-2 text-sm text-slate-500">Belum ada berkas.</p>
                @endif

                @can('update', $permohonan)
                    <form method="POST" action="{{ route('berkas.store', $permohonan) }}" enctype="multipart/form-data"
                          class="mt-3 flex flex-col gap-2 sm:flex-row">
                        @csrf
                        <input type="hidden" name="persyaratan_id" value="{{ $syarat->id }}">
                        <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png"
                               class="flex-1 rounded border border-slate-300 bg-white p-2 text-sm">
                        <button class="rounded bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-600">
                            {{ $berkas ? 'Ganti' : 'Unggah' }}
                        </button>
                    </form>
                @endcan
            </div>
        @endforeach
    </div>

    @can('update', $permohonan)
        <form method="POST" action="{{ route('permohonan.ajukan', $permohonan) }}"
              onsubmit="return confirm('Ajukan permohonan ini?')" class="mt-4">
            @csrf
            <button class="rounded bg-emerald-800 px-5 py-2 text-sm font-medium text-white hover:bg-emerald-700">Ajukan</button>
        </form>
    @endcan
</div>

{{-- Verifikasi (petugas) --}}
@can('verify', $permohonan)
<div class="mt-5 rounded border border-emerald-300 bg-emerald-50/40 p-5">
    <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-emerald-900">Verifikasi</h2>

    <form method="POST" action="{{ route('petugas.verifikasi', $permohonan) }}" class="space-y-4">
        @csrf

        @foreach ($permohonan->berkas as $b)
            <div class="space-y-2 rounded border border-slate-200 bg-white p-3">
                <p class="font-semibold">{{ $b->persyaratan->nama }}</p>
                <select name="berkas[{{ $b->id }}][status]" required class="w-full rounded border border-slate-300 p-2 text-sm">
                    @php($pilih = old("berkas.{$b->id}.status", in_array($b->status, ['valid', 'tidak_valid']) ? $b->status : ''))
                    <option value="">Pilih hasil pemeriksaan</option>
                    <option value="valid" @selected($pilih === 'valid')>Valid</option>
                    <option value="tidak_valid" @selected($pilih === 'tidak_valid')>Tidak valid</option>
                </select>
                <input name="berkas[{{ $b->id }}][catatan]" maxlength="500"
                       value="{{ old("berkas.{$b->id}.catatan", $b->catatan) }}"
                       placeholder="Catatan berkas (opsional)" class="w-full rounded border border-slate-300 p-2 text-sm">
            </div>
        @endforeach

        <label class="block text-sm font-medium">Keputusan
            <select name="keputusan" required class="mt-1 w-full rounded border border-slate-300 p-2 text-sm font-normal">
                <option value="">Pilih keputusan</option>
                <option value="disetujui" @selected(old('keputusan') === 'disetujui')>Disetujui</option>
                <option value="perlu_revisi" @selected(old('keputusan') === 'perlu_revisi')>Perlu revisi</option>
                <option value="ditolak" @selected(old('keputusan') === 'ditolak')>Ditolak</option>
            </select>
        </label>

        <label class="block text-sm font-medium">Catatan umum (wajib jika tidak disetujui)
            <textarea name="catatan" maxlength="1000" rows="3"
                      class="mt-1 w-full rounded border border-slate-300 p-2 text-sm font-normal">{{ old('catatan') }}</textarea>
        </label>

        <button class="rounded bg-emerald-800 px-5 py-2 text-sm font-medium text-white hover:bg-emerald-700">Simpan keputusan</button>
    </form>
</div>
@endcan

{{-- Unduh PDF --}}
@can('download', $permohonan)
    <div class="mt-5">
        <a href="{{ route('surat.pdf', $permohonan) }}"
           class="inline-block rounded bg-emerald-800 px-5 py-2 text-sm font-medium text-white hover:bg-emerald-700">Unduh surat PDF (simulasi)</a>
    </div>
@endcan

{{-- Riwayat --}}
<div class="mt-5 rounded border border-slate-200 p-5">
    <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-slate-600">Riwayat status</h2>
    <ol class="space-y-3 border-l-2 border-slate-200 pl-4">
        @foreach ($permohonan->riwayat as $r)
            <li class="relative">
                <span class="absolute -left-[1.4rem] top-1.5 h-2.5 w-2.5 rounded-full bg-emerald-700"></span>
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <x-status-badge :status="$r->status" />
                    <span class="text-xs text-slate-500">{{ $r->created_at->format('d-m-Y H:i') }}</span>
                </div>
                @if ($r->catatan)
                    <p class="mt-1 text-sm text-slate-700">{{ $r->catatan }}</p>
                @endif
            </li>
        @endforeach
    </ol>
</div>
@endsection